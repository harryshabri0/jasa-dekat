<?php

namespace App\Services\AI;

use App\Models\AIKnowledgeDocument;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AIKnowledgeRetriever
{
    private const STOP_WORDS = [
        'ada',
        'agar',
        'akan',
        'aku',
        'apa',
        'atau',
        'bagaimana',
        'bisa',
        'buat',
        'cara',
        'dan',
        'dari',
        'di',
        'dengan',
        'gimana',
        'ini',
        'itu',
        'jadi',
        'jasa',
        'jika',
        'kalau',
        'ke',
        'mau',
        'saya',
        'sebagai',
        'untuk',
        'yang',
    ];

    private const SHORT_KEYWORDS = [
        'ac',
    ];

    /**
     * @return array{
     *     context: string,
     *     sources: array<int, array{id: int, title: string, topic: string, score: int}>
     * }
     */
    public function retrieve(string $question, int $limit = 4): array
    {
        $tokens = $this->tokens($question);

        if ($tokens->isEmpty()) {
            return [
                'context' => '',
                'sources' => [],
            ];
        }

        $documents = AIKnowledgeDocument::active()
            ->orderBy('priority')
            ->get()
            ->map(function (AIKnowledgeDocument $document) use ($tokens): array {
                $score = $this->score($document, $tokens);

                return [
                    'document' => $document,
                    'score' => $score,
                ];
            })
            ->filter(fn (array $item): bool => $item['score'] > 0)
            ->sortByDesc(fn (array $item): int => ($item['score'] * 10) - $item['document']->priority)
            ->take($limit)
            ->values();

        return [
            'context' => $this->formatContext($documents),
            'sources' => $documents
                ->map(fn (array $item): array => [
                    'id' => $item['document']->id,
                    'title' => $item['document']->title,
                    'topic' => $item['document']->topic,
                    'score' => $item['score'],
                ])
                ->all(),
        ];
    }

    private function score(AIKnowledgeDocument $document, Collection $tokens): int
    {
        $haystack = Str::lower(implode(' ', [
            $document->title,
            $document->topic,
            $document->audience,
            implode(' ', $document->keywords ?? []),
            $document->content,
        ]));

        $score = 0;

        foreach ($tokens as $token) {
            if (Str::contains(Str::lower($document->title), $token)) {
                $score += 8;
            }

            if (Str::contains(Str::lower($document->topic), $token)) {
                $score += 6;
            }

            foreach ($document->keywords ?? [] as $keyword) {
                if (Str::contains(Str::lower($keyword), $token) || Str::contains($token, Str::lower($keyword))) {
                    $score += 5;
                }
            }

            if (Str::contains($haystack, $token)) {
                $score += 2;
            }
        }

        return $score;
    }

    private function tokens(string $question): Collection
    {
        return collect(preg_split('/[^a-z0-9]+/i', Str::lower($question)) ?: [])
            ->map(fn (string $token): string => trim($token))
            ->filter(fn (string $token): bool => strlen($token) >= 3 || in_array($token, self::SHORT_KEYWORDS, true))
            ->reject(fn (string $token): bool => in_array($token, self::STOP_WORDS, true))
            ->unique()
            ->values();
    }

    /**
     * @param  Collection<int, array{document: AIKnowledgeDocument, score: int}>  $documents
     */
    private function formatContext(Collection $documents): string
    {
        if ($documents->isEmpty()) {
            return '';
        }

        return $documents
            ->map(function (array $item, int $index): string {
                $document = $item['document'];
                $number = $index + 1;

                return <<<CONTEXT
[$number] {$document->title}
Topik: {$document->topic}
Audiens: {$document->audience}
Isi: {$document->content}
CONTEXT;
            })
            ->implode("\n\n");
    }
}
