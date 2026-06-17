<?php

namespace Database\Seeders;

use App\Enums\CourseType;
use App\Enums\Grade;
use App\Enums\UserRole;
use App\Models\Booklet;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPhone = config('milad_chem.seed.admin_phone', '09120000000');

        $admin = User::query()->updateOrCreate(
            ['phone' => $adminPhone],
            ['name' => 'مدیر سیستم', 'role' => UserRole::Admin],
        );
        $admin->profile()->updateOrCreate(['user_id' => $admin->id], []);

        $grades = [Grade::G10, Grade::G11, Grade::G12];
        $types = [
            ['type' => CourseType::Konkur, 'label' => 'کنکور'],
            ['type' => CourseType::ZeroToHundred, 'label' => 'صفر تا صد'],
            ['type' => CourseType::JamBandi, 'label' => 'جمع‌بندی'],
            ['type' => CourseType::FinalExam, 'label' => 'امتحان نهایی'],
        ];

        foreach ($grades as $grade) {
            foreach ($types as $typeData) {
                $type = $typeData['type'];
                $typeLabel = $typeData['label'];
                $slug = 'g'.$grade->value.'-'.$type->value;
                $title = "شیمی {$grade->value}م {$typeLabel}";

                $course = Course::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'title' => $title,
                        'short_title' => $typeLabel,
                        'image' => "/images/courses/{$slug}.jpg",
                        'grade' => $grade,
                        'course_type' => $type,
                        'rating' => 4.5,
                        'duration' => '۴۰ ساعت',
                        'description' => "دوره {$title} با میلاد",
                    ],
                );

                $course->detail()->updateOrCreate(
                    ['course_id' => $course->id],
                    [
                        'intro_video_url' => 'https://example.com/intro/'.$slug,
                        'extended_description' => "توضیحات کامل دوره {$title}",
                        'instructor_name' => 'میلاد',
                        'instructor_role' => 'مدرس شیمی',
                        'instructor_avatar' => '/images/instructor.jpg',
                    ],
                );

                $course->learnItems()->delete();
                foreach (['مبانی', 'تمرین', 'آزمون'] as $i => $item) {
                    $course->learnItems()->create(['content' => $item, 'sort_order' => $i]);
                }

                $course->faqs()->delete();
                $course->faqs()->create([
                    'question' => 'این دوره برای چه کسانی مناسب است؟',
                    'answer' => 'دانش‌آموزان پایه '.$grade->value,
                    'sort_order' => 0,
                ]);

                $course->tags()->delete();
                $course->tags()->create(['tag' => 'شیمی', 'sort_order' => 0]);
                $course->tags()->create(['tag' => $typeLabel, 'sort_order' => 1]);

                $topic = $course->topics()->updateOrCreate(
                    ['title' => 'فصل ۱'],
                    ['is_free' => true, 'sort_order' => 0],
                );

                $topic->episodes()->delete();
                $topic->episodes()->createMany([
                    ['title' => 'قسمت ۱', 'duration' => '۱۵:۰۰', 'price_toman' => 0, 'sort_order' => 0],
                    ['title' => 'قسمت ۲', 'duration' => '۲۰:۰۰', 'price_toman' => 0, 'sort_order' => 1],
                ]);
                $topic->load('episodes');
                $topic->save();

                $paidTopic = $course->topics()->updateOrCreate(
                    ['title' => 'فصل ۲'],
                    ['is_free' => false, 'sort_order' => 1],
                );

                $paidTopic->episodes()->delete();
                $paidTopic->episodes()->createMany([
                    ['title' => 'قسمت ۱', 'duration' => '۱۸:۰۰', 'price_toman' => 150000, 'sort_order' => 0],
                    ['title' => 'قسمت ۲', 'duration' => '۲۲:۰۰', 'price_toman' => 150000, 'sort_order' => 1],
                ]);
                $paidTopic->load('episodes');
                $paidTopic->save();
            }
        }

        $booklets = [
            ['slug' => 'g10-summary', 'title' => 'جزوه جمع‌بندی دهم', 'grade' => Grade::G10, 'price' => 120000],
            ['slug' => 'g11-summary', 'title' => 'جزوه جمع‌بندی یازدهم', 'grade' => Grade::G11, 'price' => 120000],
            ['slug' => 'g12-summary', 'title' => 'جزوه جمع‌بندی دوازدهم', 'grade' => Grade::G12, 'price' => 150000],
        ];

        foreach ($booklets as $data) {
            Booklet::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'image' => '/images/booklets/'.$data['slug'].'.jpg',
                    'grade' => $data['grade'],
                    'price_toman' => $data['price'],
                    'description' => $data['title'],
                ],
            );
        }
    }
}
