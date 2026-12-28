<?php

declare(strict_types=1);

namespace Tengbot\PromptLint;

final class PromptLint
{
    /** @var list<string> */
    private const ALLOWED_RATIOS = ['1:1', '16:9', '9:16', '4:3', '3:4', '3:2', '2:3'];

    /**
     * Lint a prompt string for length, contradictory phrasing, and aspect ratio tags.
     *
     * @return array{ok: bool, words: int, issues: list<string>}
     */
    public static function lint(string $prompt, ?string $aspectRatio = null): array
    {
        $trimmed = trim($prompt);
        $issues = [];

        if ($trimmed === '') {
            return ['ok' => false, 'words' => 0, 'issues' => ['Prompt cannot be empty.']];
        }

        $words = preg_split('/\s+/u', $trimmed) ?: [];
        $count = count($words);

        if ($count < 4) {
            $issues[] = 'Prompt is very short (<4 words); add subject, lighting, and framing.';
        }
        if ($count > 220) {
            $issues[] = 'Prompt exceeds 220 words; trim redundant adjectives to reduce drift.';
        }
        if (preg_match('/\b(no|without|avoid)\s+(blur|watermark|text)\b/i', $trimmed) === 1) {
            $issues[] = 'Consider moving exclusion phrases into a dedicated negative-prompt field.';
        }
        if ($aspectRatio !== null && !in_array($aspectRatio, self::ALLOWED_RATIOS, true)) {
            $issues[] = 'Unsupported aspect ratio: ' . $aspectRatio;
        }

        return [
            'ok' => $issues === [],
            'words' => $count,
            'issues' => $issues,
        ];
    }
}
