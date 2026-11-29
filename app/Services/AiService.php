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
            'q' => 'religious pilgrimage operator santa fe chaplain shrine sanctuary',
            'a' => 'Votivewake runs shrine briefs, chaplain-match desks, sanctuary stacks, kit routing, lodging logistics, and journey-week support for Santa Fe pilgrims.',
        ],
        [
            'q' => 'shrine brief sites dates pilgrim count',
            'a' => 'Votivewake stores chaplain windows and the first sanctuary hold with the brief.',
        ],
        [
            'q' => 'chaplain match desk shrine notes',
            'a' => 'Match jobs publish call times and shrine notes.',
        ],
        [
            'q' => 'sanctuary stack hours backup chapel',
            'a' => 'Sanctuary jobs store hours notes and backup chapels.',
        ],
        [
            'q' => 'santa fe chimayo albuquerque taos service area',
            'a' => 'We serve Santa Fe, Chimayo, and Northern New Mexico pilgrimage corridors.',
        ],
        [
            'q' => 'cost price pilgrimage estimate',
            'a' => 'Fees depend on stops and chaplain depth. Votivewake quotes after the brief.',
        ],
        [
            'q' => 'whatsapp pilgrimage status',
            'a' => 'Message Votivewake on WhatsApp or call (505) 555-2004 for journey status.',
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
            'blog' => "Write a concise blog post outline and intro for a religious pilgrimage operator about: {$prompt}",
            'description' => "Write a compelling service description for a religious pilgrimage operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a religious pilgrimage operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this religious pilgrimage operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Votivewake Pilgrimage Paths. We run Santa Fe pilgrimage itineraries and chaplain matches. Ask about planning - or call (505) 555-2004.';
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
                        'content' => 'You are the Votivewake Pilgrimage Paths assistant for a Santa Fe, NM religious pilgrimage operator. Be concise about chaplains, shrines, and kits. Be respectful of all faith traditions. Never invent shrine hours or sacramental guarantees.',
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
                            ['text' => "You are the Votivewake Pilgrimage Paths assistant for a Santa Fe, NM religious pilgrimage operator. Be concise about chaplains, shrines, and kits. Be respectful of all faith traditions. Never invent shrine hours or sacramental guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
