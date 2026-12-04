<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateWebsiteRequest;
use App\Models\SiteSetting;
use App\Services\WebsiteBuilder\GenerationException;
use App\Services\WebsiteBuilder\WebsiteBriefImporter;
use App\Services\WebsiteBuilder\WebsiteDraftGenerator;
use Illuminate\Http\Request;

class WebsiteBuilderController extends Controller
{
    public function index(WebsiteDraftGenerator $generator)
    {
        $phone = preg_replace('/\D/', '', SiteSetting::get('whatsapp_number', '6281285244048'));
        $consultation = preg_match('/^\d{8,15}$/D', $phone) ? 'https://wa.me/'.$phone : route('home').'#contact';

        return view('builder.index', ['aiAvailable' => $generator->available(), 'consultation' => $consultation]);
    }

    public function import(Request $request, WebsiteBriefImporter $importer)
    {
        $input = $request->validate(['document' => ['required', 'string', 'max:20000']]);
        try {
            $notices = [];
            $brief = $importer->import($input['document'], $notices);

            return response()->json(['brief' => $brief, 'source' => 'ai', 'notices' => $notices])->header('Cache-Control', 'no-store');
        } catch (GenerationException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status)->header('Cache-Control', 'no-store');
        }
    }

    public function store(GenerateWebsiteRequest $request, WebsiteDraftGenerator $generator)
    {
        try {
            return response()->json(['copy' => $generator->generate($request->validated()), 'source' => 'ai'])->header('Cache-Control', 'no-store');
        } catch (GenerationException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status)->header('Cache-Control', 'no-store');
        }
    }
}
