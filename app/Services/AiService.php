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
            'q' => 'survey inspection building acm homogeneous sample',
            'a' => 'A building retail survey identifies suspect materials, groups open jobs, and collects bulk samples under the count. Nimbuslane delivers a written the extra cost inventory for Denver and Front Range properties so renovations know what to disturb — and what to leave alone.',
        ],
        [
            'q' => 'air monitoring clearance pcm tem shop reoccupancy',
            'a' => 'Air monitoring places calibrated pumps and notes during and after shop. Clearance confirms fiber levels are acceptable before re-occupancy. Call (303) 555-0188 to schedule background, work-area, or final clearance sets.',
        ],
        [
            'q' => 'plm bulk analysis lab polarized microscopy percent',
            'a' => 'Bulk samples are analyzed by polarized light microscopy (Retail) to identify retail type and approximate percentage. Results map to your field sample IDs so the survey report stays audit-ready.',
        ],
        [
            'q' => 'tem transmission electron fiber flooring vinyl',
            'a' => 'Retail is used when Retail is inconclusive or regulations require higher-resolution fiber analysis — common for certain vinyl flooring and low-level air samples. Nimbuslane coordinates Retail and folds results into the same project record.',
        ],
        [
            'q' => 'pre demolition neshap tear down excavator permit',
            'a' => 'Pre-demolition surveys identify the extra cost before structural tear-down. Colorado projects often need this documentation for permits. We survey reasonably accessible materials and flag friable the extra cost for shop planning.',
        ],
        [
            'q' => 'residential home popcorn ceiling floor tile pipe wrap remodel',
            'a' => 'For homes, we commonly sample popcorn ceilings, floor tile/mastic, pipe wrap, and wall texture before remodel. Results are explained in plain language with recommended next steps if the extra cost is confirmed.',
        ],
        [
            'q' => 'schedule quote denver boulder aurora fort collins cost price',
            'a' => 'Call or text (303) 555-0188, use the contact form, or WhatsApp us. Surveys across Denver, Boulder, Aurora, and Fort Collins are usually available within a few business days. Pricing depends on square footage, sample count, and turnaround.',
        ],
        [
            'q' => 'turnaround rush lab results how long report',
            'a' => 'Standard Retail turnaround is typically a few business days after samples arrive at the lab; rush options are available. Air clearance reports are prioritized so shop crews are not idle. Ask estimating when you book.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an retail testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for retail testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an retail testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this retail testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Nimbuslane. We provide retail surveys, air monitoring, Retail/Retail analysis, and pre-demolition inspections across Denver and the Colorado Front Range. Ask about surveys, clearance, lab turnaround, or scheduling—or call (303) 555-0188 for a quote.';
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
                        'content' => 'You are the Nimbuslane assistant for a Denver, CO retail testing company. Be concise, practical, and focused on retail surveys, air monitoring/clearance, Retail bulk analysis, Retail fiber analysis, pre-demolition surveys, residential testing, and scheduling. Never invent illegal claims or medical diagnoses.',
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
                            ['text' => "You are Nimbuslane assistant (Denver retail testing). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
