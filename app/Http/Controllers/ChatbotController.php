<?php

namespace App\Http\Controllers;

use App\Models\ChatbotKnowledge;
use App\Models\ChatbotLog;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $locale = $this->resolveLocale($request);
        app()->setLocale($locale);

        $message = trim((string) $request->input('message', ''));

        if ($message === '') {
            return response()->json([
                'reply' => $locale === 'en'
                    ? 'Hello! I am KOOTA Services smart assistant. Please type your question or service needs.'
                    : 'Halo! Saya asisten pintar KOOTA Services. Silakan tulis pertanyaan atau kebutuhan layanan Anda.',
            ], 422);
        }

        $reply = $this->resolveResponse($message, $locale);

        return response()->json([
            'reply' => $reply,
        ]);
    }

    protected function resolveLocale(Request $request): string
    {
        $locale = strtolower((string) $request->input('locale', app()->getLocale()));
        return str_starts_with($locale, 'en') ? 'en' : 'id';
    }

    protected function resolveResponse(string $message, string $locale = 'id'): string
    {
        $normalized = mb_strtolower(trim($message));

        // 0. Quick greeting detection
        if ($this->isGreeting($normalized)) {
            $greetingReply = $locale === 'en'
                ? 'Hello! Welcome to KOOTA Services. I am KOOTA\'s virtual assistant. How can we help you with Home Cleaning, Home Repair & Handyman, or Waste Management? Feel free to type your question or consult directly with us!'
                : 'Halo! Selamat datang di KOOTA Services. Saya asisten virtual KOOTA. Ada yang bisa kami bantu seputar pembersihan rumah (home cleaning), perbaikan rumah & tukang, atau pengangkutan sampah? Silakan ketik pertanyaan Anda atau konsultasikan langsung!';
            ChatbotLog::create([
                'user_message' => $message,
                'bot_reply' => $greetingReply,
                'matched_source' => 'Greeting',
                'is_resolved' => true,
            ]);
            return $greetingReply;
        }

        // 1. Tier 1: Search Database Knowledge Base (ChatbotKnowledge)
        $knowledgeMatch = $this->findBestKnowledgeMatch($message);
        if ($knowledgeMatch !== null) {
            $knowledgeMatch->increment('hit_count');
            $reply = $locale === 'en'
                ? (string) __($knowledgeMatch->answer, [], 'en')
                : (string) $knowledgeMatch->answer;

            ChatbotLog::create([
                'user_message' => $message,
                'bot_reply' => $reply,
                'matched_source' => 'Knowledge Base: ' . $knowledgeMatch->category,
                'chatbot_knowledge_id' => $knowledgeMatch->id,
                'is_resolved' => true,
            ]);

            return $reply;
        }

        // 2. Tier 2: Search Core Business Models (Service & Solutions)
        $serviceReply = $this->findServiceMatch($message, $locale);
        if ($serviceReply !== null) {
            ChatbotLog::create([
                'user_message' => $message,
                'bot_reply' => $serviceReply['reply'],
                'matched_source' => 'Layanan: ' . $serviceReply['title'],
                'is_resolved' => true,
            ]);

            return $serviceReply['reply'];
        }

        // 3. Tier 3: Search General FAQ Model
        $faqReply = $this->findFaqMatch($message, $locale);
        if ($faqReply !== null) {
            ChatbotLog::create([
                'user_message' => $message,
                'bot_reply' => $faqReply,
                'matched_source' => 'FAQ Website',
                'is_resolved' => true,
            ]);

            return $faqReply;
        }

        // 4. Tier 4: Search Portfolio / Projects
        $portfolioReply = $this->findPortfolioMatch($message, $locale);
        if ($portfolioReply !== null) {
            ChatbotLog::create([
                'user_message' => $message,
                'bot_reply' => $portfolioReply,
                'matched_source' => 'Portofolio',
                'is_resolved' => true,
            ]);

            return $portfolioReply;
        }

        // 5. Tier 5: OpenAI Fallback (if API key is present)
        $openAiKey = trim((string) config('services.openai.key'));
        if ($openAiKey !== '') {
            $aiReply = $this->requestAiReply($message, $locale);
            if ($aiReply !== null) {
                ChatbotLog::create([
                    'user_message' => $message,
                    'bot_reply' => $aiReply,
                    'matched_source' => 'OpenAI AI Assistant',
                    'is_resolved' => true,
                ]);

                return $aiReply;
            }
        }

        // 6. Tier 6: Unresolved Query Logging & Helpful Fallback
        $fallbackReply = $locale === 'en'
            ? 'Hello! Thank you for your question. We can assist you with KOOTA Services such as Home Cleaning, Home Repair, and Waste Management across Surabaya, Sidoarjo, Gresik, Bali, and Jakarta. Your question has been logged by our system for further review. For a fast response and direct consultation with our technical team, please contact our WhatsApp at 0812-1759-7109 or visit the Consultation & Booking page.'
            : 'Halo! Terima kasih atas pertanyaan Anda. Kami dapat membantu Anda terkait layanan KOOTA Services seperti Home Cleaning, Perbaikan Rumah, dan Pengangkutan Sampah di area Surabaya, Sidoarjo, Gresik, Bali, dan Jakarta. Pertanyaan ini telah dicatat sistem kami agar dapat dievaluasi lebih lanjut. Untuk respons cepat dan konsultasi langsung dengan tim teknis kami, silakan hubungi WhatsApp kami di 0812-1759-7109 atau kunjungi halaman Konsultasi & Reservasi.';

        ChatbotLog::create([
            'user_message' => $message,
            'bot_reply' => $fallbackReply,
            'matched_source' => 'Belum Terjawab (Fallback)',
            'chatbot_knowledge_id' => null,
            'is_resolved' => false,
        ]);

        return $fallbackReply;
    }

    protected function isGreeting(string $normalized): bool
    {
        $clean = trim(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $normalized));
        $clean = preg_replace('/\s+/', ' ', $clean);

        $greetings = [
            'halo', 'hai', 'hi', 'hey', 'hello', 'good morning', 'good afternoon', 'good evening', 'greetings',
            'selamat pagi', 'selamat siang', 'selamat sore', 'selamat malam',
            'pagi', 'siang', 'sore', 'malam', 'morning', 'afternoon', 'evening',
            'assalamualaikum', 'tes', 'test', 'ping', 'halo admin', 'halo koota', 'pagi min', 'hello koota', 'hi koota'
        ];

        if (in_array($clean, $greetings, true)) {
            return true;
        }

        // Check if message consists primarily of greeting terms (e.g. "halo selamat pagi", "hai halo")
        $words = explode(' ', $clean);
        if (count($words) <= 3) {
            $matchedWords = array_filter($words, fn($w) => in_array($w, ['halo', 'hai', 'hi', 'hey', 'hello', 'good', 'morning', 'afternoon', 'evening', 'greetings', 'selamat', 'pagi', 'siang', 'sore', 'malam', 'koota', 'admin', 'min'], true));
            if (count($matchedWords) === count($words)) {
                return true;
            }
        }

        return false;
    }

    protected function findBestKnowledgeMatch(string $message): ?ChatbotKnowledge
    {
        $cleanMessage = mb_strtolower((string) preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $message));
        $userWords = array_values(array_filter(explode(' ', $cleanMessage), fn ($w) => mb_strlen($w) >= 2));

        $knowledges = ChatbotKnowledge::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $bestMatch = null;
        $highestScore = 0;

        foreach ($knowledges as $item) {
            $score = 0;
            $questions = array_unique([
                mb_strtolower((string) $item->question),
                mb_strtolower((string) __($item->question, [], 'en')),
            ]);
            $categories = array_unique([
                mb_strtolower((string) $item->category),
                mb_strtolower((string) __($item->category, [], 'en')),
            ]);
            $keywordsJoined = mb_strtolower((string) ($item->keywords ?? '')) . ',' . mb_strtolower((string) __((string) ($item->keywords ?? ''), [], 'en'));

            // 1. Exact or near phrase match with question (ID or EN)
            foreach ($questions as $q) {
                if ($q !== '' && (Str::contains($cleanMessage, $q) || Str::contains($q, $cleanMessage))) {
                    $score += 35;
                    break;
                }
            }

            // 2. Keyword phrase containment (high weight, deduplicated across ID & EN)
            $phrases = array_unique(array_filter(array_map('trim', explode(',', $keywordsJoined))));
            foreach ($phrases as $phrase) {
                if (Str::contains($cleanMessage, $phrase)) {
                    $score += str_contains($phrase, ' ') ? 20 : 12;
                }
            }

            // 3. User word matching against question and keywords words
            $kwWords = array_values(array_unique(array_filter(explode(' ', preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $keywordsJoined)), fn ($w) => mb_strlen($w) >= 3)));
            $qWords = array_values(array_unique(array_filter(explode(' ', preg_replace('/[^\p{L}\p{N}\s]/u', ' ', implode(' ', $questions))), fn ($w) => mb_strlen($w) >= 3)));

            foreach ($userWords as $uWord) {
                if (in_array($uWord, $kwWords, true)) {
                    $score += 4;
                }
                if (in_array($uWord, $qWords, true)) {
                    $score += 3;
                }
            }

            // 4. Category bonus
            foreach ($categories as $cat) {
                if ($cat !== '' && Str::contains($cleanMessage, $cat)) {
                    $score += 5;
                    break;
                }
            }

            if ($score > $highestScore) {
                $highestScore = $score;
                $bestMatch = $item;
            }
        }

        // Threshold score for confident match
        if ($highestScore >= 8) {
            return $bestMatch;
        }

        return null;
    }

    protected function findServiceMatch(string $message, string $locale = 'id'): ?array
    {
        $cleanMessage = mb_strtolower((string) preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $message));
        $services = Service::with('solutions')->get();

        foreach ($services as $service) {
            $serviceTitles = [
                mb_strtolower((string) $service->title),
                mb_strtolower((string) __($service->title, [], 'en')),
            ];
            $serviceCats = [
                mb_strtolower((string) $service->category),
                mb_strtolower((string) __($service->category, [], 'en')),
            ];

            $matchedSolution = null;
            foreach ($service->solutions as $sol) {
                $solTitles = [
                    mb_strtolower((string) $sol->title),
                    mb_strtolower((string) __($sol->title, [], 'en')),
                ];
                foreach ($solTitles as $solTitle) {
                    if ($solTitle !== '' && Str::contains($cleanMessage, $solTitle)) {
                        $matchedSolution = $sol;
                        break 2;
                    }
                }
            }

            $matchesService = false;
            foreach (array_merge($serviceTitles, $serviceCats) as $term) {
                if ($term !== '' && Str::contains($cleanMessage, $term)) {
                    $matchesService = true;
                    break;
                }
            }

            if ($matchedSolution !== null || $matchesService) {
                $localizedTitle = $locale === 'en' ? (string) __($service->title, [], 'en') : (string) $service->title;
                $localizedDesc = $locale === 'en' ? (string) __((string) $service->description, [], 'en') : (string) $service->description;

                $reply = $locale === 'en'
                    ? "KOOTA Services provides **" . e($localizedTitle) . "** service.\n\n"
                    : "KOOTA Services menyediakan layanan **" . e($localizedTitle) . "**.\n\n";

                if ($matchedSolution !== null) {
                    $solTitle = $locale === 'en' ? (string) __($matchedSolution->title, [], 'en') : (string) $matchedSolution->title;
                    $solDesc = $locale === 'en' ? (string) __((string) $matchedSolution->description, [], 'en') : (string) $matchedSolution->description;
                    $reply .= ($locale === 'en' ? "Specifically for **" : "Khusus untuk **") . e($solTitle) . "**:\n" . e($solDesc) . "\n\n";
                } elseif ($localizedDesc !== '') {
                    $reply .= e(Str::limit($localizedDesc, 200)) . "\n\n";
                }

                if ($service->solutions->isNotEmpty()) {
                    $solutionNames = $service->solutions->pluck('title')
                        ->map(fn ($t) => $locale === 'en' ? (string) __($t, [], 'en') : (string) $t)
                        ->take(4)
                        ->implode(', ');
                    $reply .= ($locale === 'en' ? "Service scope: " : "Cakupan solusi: ") . $solutionNames . ".\n\n";
                }

                $reply .= $locale === 'en'
                    ? "You can view full details in the Services menu or book directly via our Consultation page or WhatsApp at 0812-1759-7109."
                    : "Anda dapat melihat detail lengkap di menu Layanan atau reservasi langsung melalui halaman Konsultasi atau WhatsApp 0812-1759-7109.";

                return [
                    'title' => $service->title,
                    'reply' => $reply,
                ];
            }
        }

        return null;
    }

    protected function findFaqMatch(string $message, string $locale = 'id'): ?string
    {
        $search = mb_strtolower((string) preg_replace('/[^a-z0-9\s]/i', ' ', $message));
        $keywords = array_values(array_filter(array_unique(preg_split('/\s+/', $search) ?: []), fn ($word) => strlen($word) > 2));

        if (empty($keywords)) {
            return null;
        }

        $faqs = Faq::query()->orderBy('order')->get();
        $bestMatch = null;
        $bestScore = 0;

        foreach ($faqs as $faq) {
            $haystack = mb_strtolower(
                ($faq->question ?? '') . ' ' . ($faq->answer ?? '') . ' ' .
                __($faq->question ?? '', [], 'en') . ' ' . __($faq->answer ?? '', [], 'en')
            );
            $score = 0;

            foreach ($keywords as $keyword) {
                if (Str::contains($haystack, $keyword)) {
                    $score += 2;
                }
            }

            if ($search !== '' && Str::contains($haystack, $search)) {
                $score += 6;
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $faq;
            }
        }

        if ($bestMatch && $bestScore >= 4) {
            return $locale === 'en'
                ? trim((string) __((string) $bestMatch->answer, [], 'en'))
                : trim((string) $bestMatch->answer);
        }

        return null;
    }

    protected function findPortfolioMatch(string $message, string $locale = 'id'): ?string
    {
        $clean = mb_strtolower($message);
        $portfolioKeywords = ['portofolio', 'portfolio', 'proyek', 'project', 'projects', 'hasil kerja', 'dokumentasi', 'documentation', 'klien', 'client', 'clients', 'koleksi', 'gallery'];

        $matched = false;
        foreach ($portfolioKeywords as $kw) {
            if (Str::contains($clean, $kw)) {
                $matched = true;
                break;
            }
        }

        if (!$matched) {
            return null;
        }

        $recentProjects = Project::latest()->take(3)->get();
        if ($recentProjects->isEmpty()) {
            return $locale === 'en'
                ? "KOOTA Services has completed various cleaning, building repair, and waste management projects for residential homes, restaurants, and commercial properties. You can view complete photo & video documentation in the Portfolio menu on our website."
                : "KOOTA Services telah menyelesaikan berbagai proyek pembersihan, perbaikan bangunan, dan pengelolaan sampah untuk rumah tinggal, restoran, hingga properti komersial. Anda dapat melihat foto & video dokumentasi lengkap di menu Portofolio pada website kami.";
        }

        $reply = $locale === 'en'
            ? "KOOTA Services has completed various high-quality projects. Some of our latest projects include:\n"
            : "KOOTA Services telah menyelesaikan berbagai proyek berkualitas. Beberapa proyek terbaru kami meliputi:\n";
        foreach ($recentProjects as $p) {
            $loc = $p->location ? ' (' . $p->location . ')' : '';
            $title = $locale === 'en' ? (string) __((string) $p->title, [], 'en') : (string) $p->title;
            $reply .= "• " . $title . $loc . "\n";
        }
        $reply .= $locale === 'en'
            ? "\nYou can view full photo and video documentation in the Portfolio menu or contact our team for a project consultation."
            : "\nAnda dapat melihat dokumentasi foto dan video lengkap di menu Portofolio atau hubungi tim kami untuk konsultasi proyek Anda.";

        return $reply;
    }

    protected function requestAiReply(string $message, string $locale = 'id'): ?string
    {
        $systemPrompt = $locale === 'en'
            ? 'You are the official assistant of KOOTA Services (Integrated Facility Care: Home Cleaning, Home Repair, and Waste Management). Service areas: Surabaya, Sidoarjo, Gresik, Bali, and Jakarta. On-site survey is 100% free. Official WhatsApp: 0812-1759-7109. Reply warmly, professionally, concisely, and clearly in English.'
            : 'Kamu adalah asisten resmi KOOTA Services (Solusi Facility Care, Home Cleaning, Perbaikan Rumah, dan Pengangkutan Sampah). Area layanan: Surabaya, Sidoarjo, Gresik, Bali, dan Jakarta. Survei lokasi 100% gratis. WhatsApp resmi: 0812-1759-7109. Jawablah dengan ramah, profesional, ringkas, dan jelas dalam bahasa Indonesia.';

        $payload = [
            'model' => config('services.openai.model', 'gpt-4o-mini'),
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
                [
                    'role' => 'user',
                    'content' => $message,
                ],
            ],
            'temperature' => 0.5,
            'max_tokens' => 300,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.key'),
            ])->timeout(15)->post(
                config('services.openai.url', 'https://api.openai.com/v1/chat/completions'),
                $payload
            );

            if ($response->failed()) {
                return null;
            }

            $content = data_get($response->json(), 'choices.0.message.content');
            $content = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $content)));

            return $content !== '' ? $content : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
