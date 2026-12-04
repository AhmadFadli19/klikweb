<?php

namespace App\Http\Controllers;

use App\Models\AiKnowledge;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function reply(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = trim($request->message);
        $lowerMsg = mb_strtolower($userMessage);
        $apiKey = config('services.gemini.key');

        // 1. Gather Database Context
        $knowledges = AiKnowledge::where('is_active', true)->orderBy('order', 'asc')->get();
        $portfolios = Portfolio::select(['title', 'category', 'short_description', 'technologies', 'url', 'slug'])->get();
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

        $waNumber = preg_replace('/\D/', '', $settings['whatsapp_number'] ?? '6281285244048');
        if (! preg_match('/^\d{8,15}$/D', $waNumber)) {
            $waNumber = '6281285244048';
        }
        $waLink = "https://wa.me/{$waNumber}?text=".urlencode('Halo KlikWeb, saya ingin berkonsultasi dan berminat untuk membuat website bisnis profesional. Boleh minta informasi lengkapnya?');

        // Pricing always follows the public consultation policy, even when AI is available.
        if (preg_match('/harga|paket|biaya|bayar|murah|tarif/u', $lowerMsg)) {
            return response()->json(['reply' => 'Biaya dan jadwal pengerjaan website disesuaikan dengan kebutuhan dan ruang lingkup. <a href="'.e($waLink).'" target="_blank" rel="noopener noreferrer">Hubungi tim KlikWeb untuk penawaran.</a>']);
        }

        // 2. Local Smart Search Engine (Guarantees Instant Accurate Answer Even Without Gemini API)
        $localAnswer = $this->searchLocalKnowledge($lowerMsg, $knowledges, $portfolios, $waLink);

        // 3. Prepare Context for Gemini API
        $context = "=== KNOWLEDGE BASE KLIKWEB ===\n";
        foreach ($knowledges as $k) {
            $context .= "• Topik: {$k->topic}\n  Detail: {$k->content}\n\n";
        }

        $context .= "=== HASIL PORTOFOLIO WEBSITES KLIKWEB ===\n";
        foreach ($portfolios as $p) {
            $context .= "• {$p->title} ({$p->category}) - Tech: {$p->technologies}\n  Deskripsi: {$p->short_description}\n  URL: https://klikweb.blog/portfolio/{$p->slug}\n\n";
        }

        $context .= "=== KONTAK RESMI KLIKWEB ===\n";
        $context .= "• Alamat Kantor: Jl. Kebon Bawang III No. 40, Kebon Bawang, Tanjung Priok, Jakarta Utara\n";
        $context .= "• Email: klikweb26@gmail.com\n";
        $context .= "• WhatsApp Admin: +62 812-8524-4048 ({$waLink})\n";
        $context .= "• Instagram: @klikwebdev (https://www.instagram.com/klikwebdev)\n";

        $systemPrompt = "Kamu adalah Asisten Pintar AI KlikWeb (KlikWeb Dev) — Layanan Pembuatan Website Profesional.\n"
            ."Jawablah pertanyaan pengguna dengan ramah, akurat, dan lengkap berdasarkan data berikut:\n\n"
            .$context."\n\n"
            ."ATURAN JAWABAN:\n"
            ."1. Gunakan Bahasa Indonesia yang ramah, sopan, dan jelas.\n"
            ."2. Jika pertanyaan tentang alamat kantor, harga, portofolio, atau kontak, jawablah secara lengkap sesuai data di atas.\n"
            ."3. Jika pertanyaan pengguna tidak ada dalam data di atas, jawablah secara sopan dan berikan tautan WhatsApp Admin: {$waLink}";

        // If API key is provided, try calling Gemini API
        if (! empty($apiKey) && ! str_starts_with($apiKey, 'AQ.')) {
            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->timeout(8)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $systemPrompt."\n\nPertanyaan Pengunjung: ".$userMessage],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 500,
                    ],
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $replyText = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

                    if ($replyText) {
                        $formattedReply = e($replyText);

                        return response()->json(['reply' => nl2br($formattedReply)]);
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Layanan chatbot Gemini tidak tersedia.');
            }
        }

        // Return Smart Local Answer (Or Intelligent Fallback)
        return response()->json(['reply' => $localAnswer]);
    }

    /**
     * Smart Knowledge Keyword Match Engine
     */
    private function searchLocalKnowledge(string $msg, $knowledges, $portfolios, string $waLink): string
    {
        // Address Query
        if (str_contains($msg, 'alamat') || str_contains($msg, 'kantor') || str_contains($msg, 'lokasi') || str_contains($msg, 'dimana') || str_contains($msg, 'di mana')) {
            return '📍 <strong>Alamat Kantor Resmi KlikWeb Dev:</strong><br>'
                .'Jl. Kebon Bawang III No. 40, Kebon Bawang, Tanjung Priok, Jakarta Utara.<br><br>'
                .'✉️ Email: <strong>klikweb26@gmail.com</strong><br>'
                ."📱 WhatsApp: <a href='{$waLink}' target='_blank' rel='noopener noreferrer' class='text-[#2563EB] font-bold underline'>+62 812-8524-4048 (Chat WA)</a><br>"
                ."📷 Instagram: <a href='https://www.instagram.com/klikwebdev?igsi=a2R4Zjg2djU5c3B0' target='_blank' rel='noopener noreferrer' class='text-[#2563EB] font-bold underline'>@klikwebdev</a>";
        }

        // Portfolios Query
        if (str_contains($msg, 'portofolio') || str_contains($msg, 'contoh') || str_contains($msg, 'karya') || str_contains($msg, 'hasil') || str_contains($msg, 'sampel')) {
            $reply = '📁 <strong>Contoh Hasil Pengembangan Website KlikWeb:</strong><br><br>';
            foreach ($portfolios as $p) {
                $reply .= '• <strong>'.e($p->title).'</strong> ('.e($p->category).')<br>  '.e($p->short_description).'<br>';
            }
            $reply .= '<br>Silakan lihat galeri portofolio lengkap di bagian atas halaman website kami!';

            return $reply;
        }

        // Check Matching Topic/Content in Database AiKnowledge
        foreach ($knowledges as $k) {
            $topicLower = mb_strtolower($k->topic);
            $contentLower = mb_strtolower($k->content);

            // Simple keyword overlap matching
            $words = explode(' ', preg_replace('/[^\w\s]/', '', $msg));
            foreach ($words as $word) {
                if (strlen($word) >= 4 && (str_contains($topicLower, $word) || str_contains($contentLower, $word))) {
                    return '💡 <strong>'.e($k->topic).'</strong><br><br>'.nl2br(e($k->content));
                }
            }
        }

        // General Smart Fallback
        return 'Terima kasih telah bertanya di KlikWeb! 🚀<br><br>'
            ."Untuk pertanyaan lebih spesifik atau berkonsultasi mengenai kebutuhan website bisnis Anda, silakan hubungi tim Admin kami via <a href='{$waLink}' target='_blank' rel='noopener noreferrer' class='text-[#2563EB] font-bold underline'>WhatsApp Admin (+62 812-8524-4048)</a>.";
    }
}
