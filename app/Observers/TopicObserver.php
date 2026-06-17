<?php

namespace App\Observers;

use App\Models\Topic;

class TopicObserver
{
    public function saving(Topic $topic): void
    {
        if ($topic->is_free) {
            $topic->price_toman = 0;

            return;
        }

        if ($topic->relationLoaded('episodes')) {
            $topic->price_toman = (int) $topic->episodes->sum('price_toman');
        } elseif ($topic->exists) {
            $topic->price_toman = (int) $topic->episodes()->sum('price_toman');
        }
    }

    public function saved(Topic $topic): void
    {
        if ($topic->wasChanged('is_free') && ! $topic->is_free) {
            $topic->price_toman = (int) $topic->episodes()->sum('price_toman');
            $topic->saveQuietly();
        }
    }
}
