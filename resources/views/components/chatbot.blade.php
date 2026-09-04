<!-- Floating AI Chatbot Gemini Widget (KlikWeb AI Assistant) -->
<div x-data="{
        isOpen: false,
        inputMessage: '',
        isLoading: false,
        messages: [
            {
                role: 'bot',
                text: 'Halo! 👋 Saya <strong>Asisten AI KlikWeb</strong>. Ada yang bisa saya bantu mengenai pembuatan website bisnis Anda hari ini?'
            }
        ],
        async sendMessage(customText = null) {
            const text = customText || this.inputMessage.trim();
            if (!text || this.isLoading) return;

            // Push User Message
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
                this.messages.push({ role: 'bot', text: data.reply || 'Maaf, terjadi sedikit kendala. Silakan coba lagi atau hubungi WA Admin kami.' });
            } catch (error) {
                this.messages.push({
                    role: 'bot',
                    text: 'Terima kasih! Untuk respon cepat dan penawaran khusus, silakan <a href=\'https://wa.me/6281285244048?text=Halo%20KlikWeb%2C%20saya%20ingin%20berkonsultasi\' target=\'_blank\' class=\'text-[#2563EB] font-bold underline\'>Chat WhatsApp Admin (+62 812-8524-4048)</a>.'
                });
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
            }
        },
        scrollToBottom() {
            $nextTick(() => {
                const chatBox = document.getElementById('chatbot-messages');
                if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
            });
        }
    }"
    class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-[999] font-sans">

    <!-- Floating Trigger Button -->
    <button @click="isOpen = !isOpen" type="button" aria-label="Tanya AI Assistant"
        class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-r from-[#2563EB] via-blue-600 to-indigo-600 text-white flex items-center justify-center shadow-[0_10px_25px_rgba(37,99,235,0.4)] hover:scale-110 active:scale-95 transition-all duration-300 border-2 border-white focus:outline-none">
        
        <!-- Bot Icon when Closed -->
        <div x-show="!isOpen" class="flex items-center justify-center p-3 sm:p-3.5">
            <img src="{{ asset('images/compro/Vector (1).png') }}" alt="AI Logo" class="w-7 h-7 sm:w-8 sm:h-8 object-contain">
            <span class="absolute -top-1 -right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
            </span>
        </div>

        <!-- Close Icon when Open -->
        <div x-show="isOpen" x-cloak class="flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
    </button>

    <!-- Chat Modal Window -->
    <div x-show="isOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-8 scale-95"
        class="absolute bottom-18 right-0 w-[92vw] sm:w-[380px] h-[520px] max-h-[82vh] bg-white rounded-3xl shadow-[0_20px_50px_rgba(15,23,42,0.25)] border border-[#E2E8F0] flex flex-col overflow-hidden select-none">

        <!-- Chat Header -->
        <div class="bg-gradient-to-r from-[#2563EB] via-blue-600 to-indigo-600 text-white p-4 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center p-2 shadow-inner border border-white/30">
                    <img src="{{ asset('images/compro/Vector (1).png') }}" alt="AI Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="font-bold text-sm leading-tight text-white flex items-center gap-1.5">
                        <span>KlikWeb AI Assistant</span>
                        <span class="text-[10px] bg-emerald-400/30 text-emerald-200 px-2 py-0.5 rounded-full border border-emerald-300/30">Gemini</span>
                    </h3>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[11px] text-blue-100">Aktif & Siap Membantu</span>
                    </div>
                </div>
            </div>
            
            <button @click="isOpen = false" type="button" class="text-white/80 hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Chat Messages Container -->
        <div id="chatbot-messages" class="flex-1 p-4 overflow-y-auto space-y-3.5 bg-slate-50/70 scroll-smooth">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start items-start gap-2.5'">
                    <!-- AI Avatar Icon for bot -->
                    <template x-if="msg.role === 'bot'">
                        <div class="w-7 h-7 rounded-full bg-[#2563EB] text-white flex items-center justify-center p-1.5 flex-shrink-0 mt-1 shadow-sm">
                            <img src="{{ asset('images/compro/Vector (1).png') }}" alt="AI Logo" class="w-full h-full object-contain">
                        </div>
                    </template>

                    <!-- Bubble Message Content -->
                    <div :class="msg.role === 'user' 
                        ? 'bg-[#2563EB] text-white rounded-2xl rounded-tr-none px-4 py-2.5 max-w-[85%] text-xs sm:text-sm shadow-md font-medium' 
                        : 'bg-white text-[#0F172A] rounded-2xl rounded-tl-none px-4 py-2.5 max-w-[88%] text-xs sm:text-sm border border-[#E2E8F0] shadow-sm leading-relaxed'"
                        x-html="msg.text">
                    </div>
                </div>
            </template>

            <!-- Loading Bouncing Indicator -->
            <div x-show="isLoading" x-cloak class="flex items-center gap-2 text-slate-400">
                <div class="w-7 h-7 rounded-full bg-[#2563EB] text-white flex items-center justify-center p-1.5 flex-shrink-0">
                    <img src="{{ asset('images/compro/Vector (1).png') }}" alt="AI Logo" class="w-full h-full object-contain">
                </div>
                <div class="bg-white border border-[#E2E8F0] px-4 py-3 rounded-2xl rounded-tl-none flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#2563EB] animate-bounce"></span>
                    <span class="w-2 h-2 rounded-full bg-[#2563EB] animate-bounce [animation-delay:0.2s]"></span>
                    <span class="w-2 h-2 rounded-full bg-[#2563EB] animate-bounce [animation-delay:0.4s]"></span>
                </div>
            </div>
        </div>

        <!-- Quick Recommendation Pills -->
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

        <!-- Input Footer Form -->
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
