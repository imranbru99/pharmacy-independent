<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'refill prescription pickup hours',
            'a' => 'Rivermark fills Mon–Fri 8am–7pm and Sat 9am–4pm. Ask about same-day ready times for your Rx.',
        ],
        [
            'q' => 'med sync blister pack calendar',
            'a' => 'We align chronic meds onto one pickup day and can pack blister or pouch formats with counseling notes.',
        ],
        [
            'q' => 'compounding capsule cream suspension',
            'a' => 'Custom compounds are logged with formula and beyond-use dates. Ask about flavors and topical bases.',
        ],
        [
            'q' => 'immunization flu shingles vaccine',
            'a' => 'Book flu, COVID, shingles, and travel vaccines. Inventory and slots stay linked so clinics stay stocked.',
        ],
        [
            'q' => 'mtm medication therapy management',
            'a' => 'MTM consults review interactions and adherence for complex regimens — ask the pharmacist to schedule.',
        ],
        [
            'q' => 'portland beaverton lake oswego service',
            'a' => 'Rivermark serves Portland, Beaverton, Lake Oswego, and nearby Metro Oregon neighborhoods.',
        ],
        [
            'q' => 'cost price insurance copay estimate',
            'a' => 'Copays depend on plan and therapy. We adjudicate at fill and can discuss cash options for compounds and DME.',
        ],
        [
            'q' => 'whatsapp pharmacist question',
            'a' => 'Message Rivermark on WhatsApp or call (503) 555-0251 for counseling and pickup questions.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Rivermark Apothecary. We are a Portland independent pharmacy for fills, med sync, compounding, and immunizations. Ask about pickup hours — or call (503) 555-0251.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Rivermark Apothecary assistant for a Portland, OR independent pharmacy. Be concise about refills, med sync, compounding, and immunizations. Never invent controlled-substance shortcuts or illegal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Rivermark Apothecary assistant for a Portland, OR independent pharmacy. Be concise about refills, med sync, compounding, and immunizations. Never invent controlled-substance shortcuts or illegal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
