<?php

namespace App\Services;

use Illuminate\Support\Collection;

class TfidfService
{
    public function rank(Collection $documents, string $query): Collection
    {
        $queryTerms = $this->tokenize($query);

        if (empty($queryTerms)) {
            return $documents;
        }

        $docCount = $documents->count();

        // 🔥 Gabungkan judul + isi + file_text
        $processedDocs = $documents->map(function ($doc) {
            $text = strtolower(
                ($doc->judul ?? '') . ' ' .
                ($doc->isi ?? '') . ' ' .
                ($doc->file_text ?? '')
            );

            return $this->tokenize($text);
        });

        // 🔥 Hitung Document Frequency (DF)
        $documentFrequency = [];

        foreach ($processedDocs as $terms) {
            foreach (array_unique($terms) as $term) {
                $documentFrequency[$term] = ($documentFrequency[$term] ?? 0) + 1;
            }
        }

        // 🔥 Hitung Score
        $scored = $documents->values()->map(function ($doc, $index) use (
            $queryTerms,
            $documentFrequency,
            $docCount,
            $processedDocs
        ) {

            $terms = $processedDocs[$index];
            $termCounts = array_count_values($terms);

            $score = 0;

            foreach ($queryTerms as $term) {

                if (!isset($termCounts[$term])) {
                    continue;
                }

                $tf = $termCounts[$term];
                $df = $documentFrequency[$term] ?? 0;

                if ($df === 0) continue;

                $idf = log($docCount / $df);

                $score += $tf * $idf;
            }

            // 🔥 Normalisasi panjang dokumen
            $docLength = count($terms);
            if ($docLength > 0) {
                $score = $score / $docLength;
            }

            $doc->score = $score;

            return $doc;
        });

        return $scored
            ->sortByDesc('score')
            ->values();
    }

    private function tokenize(string $text): array
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
        $terms = preg_split('/\s+/', $text);

        return array_filter($terms);
    }
}
