<?php

namespace App\Observers;

use App\Models\Episode;
use App\Models\Topic;

class EpisodeObserver
{
    public function saved(Episode $episode): void
    {
        $this->recalculateTopic($episode->topic_id);
    }

    public function deleted(Episode $episode): void
    {
        $this->recalculateTopic($episode->topic_id);
    }

    private function recalculateTopic(string $topicId): void
    {
        $topic = Topic::query()->with('episodes')->find($topicId);

        if (! $topic) {
            return;
        }

        $topic->save();
    }
}
