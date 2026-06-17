<?php

namespace App\Actions\Admin;

use App\Models\Course;
use App\Models\Episode;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;

class UpsertCourseAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(?Course $course, array $data): Course
    {
        return DB::transaction(function () use ($course, $data) {
            $course = $course ?? new Course;
            $course->fill([
                'slug' => $data['slug'],
                'title' => $data['title'],
                'short_title' => $data['short_title'] ?? null,
                'image' => $data['image'] ?? null,
                'grade' => $data['grade'],
                'course_type' => $data['course_type'],
                'rating' => $data['rating'] ?? 0,
                'duration' => $data['duration'] ?? null,
                'description' => $data['description'] ?? null,
            ]);
            $course->save();

            $instructor = $data['instructor'] ?? [];
            $course->detail()->updateOrCreate(
                ['course_id' => $course->id],
                [
                    'intro_video_url' => $data['intro_video_url'] ?? null,
                    'extended_description' => $data['extended_description'] ?? null,
                    'instructor_name' => $instructor['name'] ?? null,
                    'instructor_role' => $instructor['role'] ?? null,
                    'instructor_avatar' => $instructor['avatar'] ?? null,
                ],
            );

            $this->syncSimpleChildren($course, 'learnItems', $data['learn_items'] ?? [], 'content');
            $this->syncFaqs($course, $data['faqs'] ?? []);
            $this->syncSimpleChildren($course, 'tags', $data['tags'] ?? [], 'tag');
            $this->syncTopics($course, $data['topics'] ?? []);

            return $course->fresh([
                'detail', 'learnItems', 'faqs', 'tags', 'topics.episodes',
            ]);
        });
    }

    /**
     * @param  array<int, string>  $items
     */
    private function syncSimpleChildren(Course $course, string $relation, array $items, string $field): void
    {
        $course->{$relation}()->delete();

        foreach (array_values($items) as $index => $value) {
            $course->{$relation}()->create([
                $field => $value,
                'sort_order' => $index,
            ]);
        }
    }

    /**
     * @param  array<int, array{question: string, answer: string}>  $faqs
     */
    private function syncFaqs(Course $course, array $faqs): void
    {
        $course->faqs()->delete();

        foreach (array_values($faqs) as $index => $faq) {
            $course->faqs()->create([
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'sort_order' => $index,
            ]);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $topics
     */
    private function syncTopics(Course $course, array $topics): void
    {
        $keepIds = [];

        foreach (array_values($topics) as $topicIndex => $topicData) {
            $topic = ! empty($topicData['id'])
                ? $course->topics()->findOrFail($topicData['id'])
                : new Topic(['course_id' => $course->id]);

            $topic->fill([
                'title' => $topicData['title'],
                'is_free' => $topicData['is_free'] ?? false,
                'sort_order' => $topicData['sort_order'] ?? $topicIndex,
            ])->save();

            $keepIds[] = $topic->id;
            $episodeIds = [];

            foreach (array_values($topicData['episodes'] ?? []) as $episodeIndex => $episodeData) {
                $episode = ! empty($episodeData['id'])
                    ? $topic->episodes()->findOrFail($episodeData['id'])
                    : new Episode(['topic_id' => $topic->id]);

                $episode->fill([
                    'title' => $episodeData['title'],
                    'duration' => $episodeData['duration'] ?? null,
                    'price_toman' => $episodeData['price_toman'] ?? 0,
                    'sort_order' => $episodeData['sort_order'] ?? $episodeIndex,
                ])->save();
                $episodeIds[] = $episode->id;
            }

            $topic->episodes()->whereNotIn('id', $episodeIds)->delete();
            $topic->load('episodes');
            $topic->save();
        }

        $course->topics()->whereNotIn('id', $keepIds)->each(function ($topic) {
            $topic->episodes()->delete();
            $topic->delete();
        });
    }
}
