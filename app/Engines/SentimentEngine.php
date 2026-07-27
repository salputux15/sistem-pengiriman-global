<?php

namespace App\Engines;

use App\Models\PositiveWord;
use App\Models\NegativeWord;

class SentimentEngine
{
    public function analyze($text)
    {
        $words = preg_split("/\W+/", strtolower($text));
        
        // Cache the dictionaries to avoid DB calls for every article
        $positiveWords = cache()->remember("positive_words", 3600, function() {
            return PositiveWord::pluck("word")->toArray();
        });
        
        $negativeWords = cache()->remember("negative_words", 3600, function() {
            return NegativeWord::pluck("word")->toArray();
        });
        
        $positiveScore = 0;
        $negativeScore = 0;
        
        foreach ($words as $word) {
            if (in_array($word, $positiveWords)) {
                $positiveScore++;
            }
            if (in_array($word, $negativeWords)) {
                $negativeScore++;
            }
        }
        
        $total = $positiveScore + $negativeScore;
        $sentiment = "Neutral";
        $score = 0; // between -1 and 1
        
        if ($total > 0) {
            if ($positiveScore > $negativeScore) {
                $sentiment = "Positive";
            } elseif ($negativeScore > $positiveScore) {
                $sentiment = "Negative";
            }
            $score = ($positiveScore - $negativeScore) / $total;
        }
        
        return [
            "sentiment" => $sentiment,
            "positive_count" => $positiveScore,
            "negative_count" => $negativeScore,
            "score" => $score
        ];
    }
}
