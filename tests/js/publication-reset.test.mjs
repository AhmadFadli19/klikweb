import test from 'node:test';
import assert from 'node:assert/strict';
import {publishing} from '../../resources/js/builder/publishing.js';
const activeKey='klikweb.published-site.v1',archiveKey='klikweb.published-sites.v1';
const oldSite={id:'01m90e6je3eywj2xtngz1xg1v8',edit_token:'a'.repeat(64),name:'Website Lama'};
const nextSite={id:'01m90e6je3eywj2xtngz1xg1v9',edit_token:'b'.repeat(64)};

test('new chat detaches the old publication, keeps its management access, and creates a new URL',async()=>{
    const originalStorage=Object.getOwnPropertyDescriptor(globalThis,'localStorage');
    const originalLocation=Object.getOwnPropertyDescriptor(globalThis,'location');
    const originalFetch=globalThis.fetch;
    const store=new Map([[activeKey,JSON.stringify(oldSite)]]);
    Object.defineProperty(globalThis,'localStorage',{configurable:true,value:{getItem:key=>store.get(key)??null,setItem:(key,value)=>store.set(key,value),removeItem:key=>store.delete(key)}});
    Object.defineProperty(globalThis,'location',{configurable:true,value:{origin:'https://example.test'}});
    try {
        const state={...publishing,copy:{hero:{headline:'Old',description:'Old'},about:{text:''}},brief:{name:'Website Baru'},options:{publishEndpoint:'/api/published-sites',csrf:'test'},ready:true,scrollConversation(){}};
        state.publishingInit();
        assert.equal(state.publication.id,oldSite.id);
        assert.equal(state.detachPublication(),true);
        assert.equal(state.publication,null);
        assert.equal(state.publishedUrl,'');
        assert.equal(state.publishStatus,'');
        assert.equal(store.has(activeKey),false);
        assert.equal(JSON.parse(store.get(archiveKey))[0].id,oldSite.id);
        let payload;
        globalThis.fetch=async(url,options)=>{payload=JSON.parse(options.body);return {ok:true,json:async()=>nextSite};};
        await state.publishWebsite();
        assert.equal(payload.site_id,undefined);
        assert.equal(payload.edit_token,undefined);
        assert.equal(state.publication.id,nextSite.id);
        assert.equal(state.savedPublications.length,2);
        assert.equal(state.savedPublications.some(site=>site.id===oldSite.id),true);
        assert.ok(state.publishedUrl.endsWith(nextSite.id));
        const reloaded={...publishing,copy:null};
        reloaded.publishingInit();
        assert.equal(reloaded.publication,null);
        assert.equal(reloaded.publishedUrl,'');
        assert.equal(reloaded.savedPublications.length,2);
    } finally {
        if(originalStorage)Object.defineProperty(globalThis,'localStorage',originalStorage);else delete globalThis.localStorage;
        if(originalLocation)Object.defineProperty(globalThis,'location',originalLocation);else delete globalThis.location;
        globalThis.fetch=originalFetch;
    }
});
