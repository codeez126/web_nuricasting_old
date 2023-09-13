<?php

namespace App\Traits;

use GoogleTranslate;
use Exception;

trait TranslateTrait
{
    public static function translate($text, $lang)
    {
        $translatedText = GoogleTranslate::trans($text, $lang);
        return $translatedText;
    }
}
