<?php

namespace App\Traits;

use GoogleTranslate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

trait TranslateTrait
{
    public static function translate($text, $lang)
    {
        if (empty($text)) {
            return $text;
        }

        $cacheKey = 'translation.' . $lang . '.' . md5($text);

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($text, $lang) {
            $maxAttempts = 3;

            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                try {
                    return GoogleTranslate::trans($text, $lang);
                } catch (Throwable $e) {
                    $isRateLimited = $e->getCode() == 429 || str_contains($e->getMessage(), '429');

                    if (!$isRateLimited || $attempt === $maxAttempts) {
                        Log::warning('Translation failed, falling back to original text.', [
                            'lang' => $lang,
                            'error' => $e->getMessage(),
                        ]);

                        // Fall back to the original text so the calling flow (e.g. event creation) doesn't fail.
                        return $text;
                    }

                    // Exponential backoff before retrying a rate-limited request.
                    usleep((2 ** ($attempt - 1)) * 500000);
                }
            }

            return $text;
        });
    }
}
