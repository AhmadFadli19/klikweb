<section id="faq" class="py-16 sm:py-20 bg-[#EFF6FF]">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- Left Column: Header & Toggleable Gemini AI Chatbot Card -->
            <div class="lg:col-span-5" x-data="{
                    isChatOpen: false,
                    inputMessage: '',
                    isLoading: false,
                    messages: [
                        {
                            role: 'bot',
                            text: 'Halo! 👋 Saya <strong>Asisten AI KlikWeb</strong> (Gemini API). Ada yang ingin Anda tanyakan mengenai pembuatan website bisnis Anda hari ini?'
                        }
                    ],
                    async sendMessage(customText = null) {
                        const text = customText || this.inputMessage.trim();
                        if (!text || this.isLoading) return;

                        this.messages.push({ role: 'user', text: text });
                        if (!customText) this.inputMessage = '';
                        this.isLoading = true;

                        this.scrollToBottom();

                        try {
                            const response = await fetch('{{ url('/api/chat') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ message: text })
                            });

                            const data = await response.json();
                            this.messages.push({ role: 'bot', text: data.reply || 'Maaf, terjadi kendala. Silakan tanya kembali atau hubungi WhatsApp Admin.' });
                        } catch (error) {
                            this.messages.push({
                                role: 'bot',
                                text: 'Untuk penawaran khusus dan konsultasi langsung, silakan <a href=\'https://wa.me/6281285244048?text=Halo%20KlikWeb%2C%20saya%20ingin%20berkonsultasi\' target=\'_blank\' class=\'text-[#2563EB] font-bold underline\'>Chat WhatsApp Admin (+62 812-8524-4048)</a>.'
                            });
                        } finally {
                            this.isLoading = false;
                            this.scrollToBottom();
                        }
                    },
                    scrollToBottom() {
                        $nextTick(() => {
                            const chatBox = document.getElementById('faq-chatbot-messages');
                            if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
                        });
                    }
                }">
                <span class="text-xs sm:text-sm font-semibold tracking-wider text-[#2563EB] uppercase bg-white px-4 py-1.5 rounded-full border border-[#BFDBFE] shadow-sm">
                    F A Q & AI ASSISTANT
                </span>
                <h2 class="mt-4 text-2xl sm:text-3xl lg:text-[40px] font-bold text-[#0F172A] leading-tight">
                    Pertanyaan yang sering ditanyakan.
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Masih mempertimbangkan? Klik tombol AI Assistant di bawah untuk bertanya secara instant atau baca jawaban singkat di samping.
                </p>

                <!-- Toggle Button to Show/Hide Gemini AI Chatbot -->
                <button @click="isChatOpen = !isChatOpen; if(isChatOpen) scrollToBottom();" type="button"
                    class="mt-6 w-full bg-gradient-to-r from-[#2563EB] via-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white p-4 rounded-2xl shadow-lg border border-white/20 flex items-center justify-between transition-all duration-300 transform hover:scale-[1.01] active:scale-[0.99] group">
                    <div class="flex items-center gap-3 text-left">
                        <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-xl shadow-inner border border-white/30 group-hover:rotate-12 transition-transform">
                            🤖
                        </div>
                        <div>
                            <h3 class="font-bold text-sm leading-tight text-white flex items-center gap-2">
                                <span>KlikWeb AI Assistant</span>
                                <span class="text-[10px] bg-emerald-400/30 text-emerald-200 px-2 py-0.5 rounded-full border border-emerald-300/30">Gemini</span>
                            </h3>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="text-[11px] text-blue-100" x-text="isChatOpen ? 'Klik untuk menutup chat' : 'Klik untuk mulai chat instant 24/7'"></span>
                            </div>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-white transition-transform duration-300" :class="isChatOpen ? 'rotate-180' : ''">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <!-- Collapsible Gemini AI Chatbot Window -->
                <div x-show="isChatOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
                    class="mt-3 bg-white rounded-3xl border border-[#BFDBFE] shadow-2xl overflow-hidden flex flex-col h-[460px]">
                    
                    <!-- Chat Messages Box -->
                    <div id="faq-chatbot-messages" class="flex-1 p-4 overflow-y-auto space-y-3.5 bg-slate-50/70 scroll-smooth">
                        <template x-for="(msg, index) in messages" :key="index">
                            <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start items-start gap-2.5'">
                                <template x-if="msg.role === 'bot'">
                                    <div class="w-7 h-7 rounded-full bg-[#2563EB] text-white flex items-center justify-center text-xs flex-shrink-0 mt-1 shadow-sm">
                                        🤖
                                    </div>
                                </template>
                                <div :class="msg.role === 'user' 
                                    ? 'bg-[#2563EB] text-white rounded-2xl rounded-tr-none px-4 py-2.5 max-w-[85%] text-xs sm:text-sm shadow-md font-medium' 
                                    : 'bg-white text-[#0F172A] rounded-2xl rounded-tl-none px-4 py-2.5 max-w-[88%] text-xs sm:text-sm border border-[#E2E8F0] shadow-sm leading-relaxed'"
                                    x-html="msg.text">
                                </div>
                            </div>
                        </template>

                        <!-- Loading Indicator -->
                        <div x-show="isLoading" x-cloak class="flex items-center gap-2 text-slate-400">
                            <div class="w-7 h-7 rounded-full bg-[#2563EB] text-white flex items-center justify-center text-xs flex-shrink-0">
                                🤖
                            </div>
                            <div class="bg-white border border-[#E2E8F0] px-4 py-3 rounded-2xl rounded-tl-none flex items-center gap-1.5 shadow-sm">
                                <span class="w-2 h-2 rounded-full bg-[#2563EB] animate-bounce"></span>
                                <span class="w-2 h-2 rounded-full bg-[#2563EB] animate-bounce [animation-delay:0.2s]"></span>
                                <span class="w-2 h-2 rounded-full bg-[#2563EB] animate-bounce [animation-delay:0.4s]"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Recommendation Quick Pills -->
                    <div class="bg-slate-100/90 px-3 py-2 border-t border-[#E2E8F0] flex items-center gap-2 overflow-x-auto no-scrollbar" style="-ms-overflow-style: none; scrollbar-width: none;">
                        <button @click="sendMessage('Berapa harga paket pembuatan website di KlikWeb?')" type="button"
                            class="flex-shrink-0 text-[11px] font-bold text-[#2563EB] bg-white hover:bg-[#2563EB] hover:text-white px-3 py-1.5 rounded-full border border-[#BFDBFE] transition-all shadow-sm">
                            💰 Harga Paket
                        </button>
                        <button @click="sendMessage('Bisa lihat contoh portofolio karya KlikWeb?')" type="button"
                            class="flex-shrink-0 text-[11px] font-bold text-[#2563EB] bg-white hover:bg-[#2563EB] hover:text-white px-3 py-1.5 rounded-full border border-[#BFDBFE] transition-all shadow-sm">
                            📁 Contoh Portofolio
                        </button>
                        <a href="https://wa.me/6281285244048?text=Halo%20KlikWeb%2C%20saya%20ingin%20berkonsultasi" target="_blank"
                            class="flex-shrink-0 text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-500 hover:text-white px-3 py-1.5 rounded-full border border-emerald-300 transition-all shadow-sm">
                            💬 Chat WA Admin
                        </a>
                    </div>

                    <!-- Input Form -->
                    <form @submit.prevent="sendMessage()" class="p-3 bg-white border-t border-[#E2E8F0] flex items-center gap-2">
                        <input type="text" x-model="inputMessage" placeholder="Ketik pertanyaan Anda..." :disabled="isLoading"
                            class="flex-1 px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-xs sm:text-sm text-[#0F172A] transition-all">
                        
                        <button type="submit" :disabled="isLoading || !inputMessage.trim()"
                            class="w-10 h-10 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] disabled:opacity-50 text-white flex items-center justify-center transition-all shadow-md flex-shrink-0">
                            <svg class="w-4 h-4 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column: Accordion FAQ Items -->
            <div class="lg:col-span-7 space-y-4 pt-2 lg:pt-0">
                <details class="group bg-white border border-[#E2E8F0] rounded-2xl p-6 cursor-pointer shadow-sm">
                    <summary class="flex items-center justify-between text-base font-bold text-[#0F172A] list-none">
                        <span>Berapa lama proses pembuatan website?</span>
                        <svg class="w-5 h-5 text-[#2563EB] group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-sm text-[#475569] leading-relaxed border-t border-slate-100 pt-4">
                        Waktu pengerjaan disesuaikan dengan kompleksitas proyek. Rata-rata pengerjaan website company profile memakan waktu 2-4 minggu, sementara proyek yang lebih kompleks dapat memakan waktu 6-8 minggu. Timeline detail akan disampaikan saat sesi konsultasi.
                    </p>
                </details>

                <details class="group bg-white border border-[#E2E8F0] rounded-2xl p-6 cursor-pointer shadow-sm">
                    <summary class="flex items-center justify-between text-base font-bold text-[#0F172A] list-none">
                        <span>Apakah saya bisa mengubah konten website sendiri setelah selesai?</span>
                        <svg class="w-5 h-5 text-[#2563EB] group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-sm text-[#475569] leading-relaxed border-t border-slate-100 pt-4">
                        Ya, kami menyediakan CMS yang mudah digunakan sehingga Anda dapat mengupdate konten secara mandiri. Kami juga akan memberikan panduan penggunaan setelah website selesai.
                    </p>
                </details>

                <details class="group bg-white border border-[#E2E8F0] rounded-2xl p-6 cursor-pointer shadow-sm">
                    <summary class="flex items-center justify-between text-base font-bold text-[#0F172A] list-none">
                        <span>Bagaimana jika saya belum tahu persis kebutuhan website saya?</span>
                        <svg class="w-5 h-5 text-[#2563EB] group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-sm text-[#475569] leading-relaxed border-t border-slate-100 pt-4">
                        Tidak masalah. Kami akan membantu Anda mengidentifikasi kebutuhan melalui sesi konsultasi awal. Tim kami akan memandu Anda untuk menentukan jenis website yang paling sesuai dengan tujuan bisnis Anda.
                    </p>
                </details>

                <details class="group bg-white border border-[#E2E8F0] rounded-2xl p-6 cursor-pointer shadow-sm">
                    <summary class="flex items-center justify-between text-base font-bold text-[#0F172A] list-none">
                        <span>Apakah KlikWeb hanya melayani industri yang disebutkan di atas?</span>
                        <svg class="w-5 h-5 text-[#2563EB] group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-sm text-[#475569] leading-relaxed border-t border-slate-100 pt-4">
                        Tidak. Industri yang disebutkan adalah contoh area di mana kami memiliki pengalaman. Kami terbuka untuk berbagai jenis industri dan bisnis. Konsultasikan kebutuhan Anda, dan kami akan memberikan solusi yang tepat.
                    </p>
                </details>
            </div>
        </div>
    </div>
</section>
