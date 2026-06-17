<?php

namespace App\Models;

use App\Enums\CourseType;
use App\Enums\Grade;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasUuids, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'slug',
        'title',
        'short_title',
        'image',
        'grade',
        'course_type',
        'rating',
        'duration',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'grade' => Grade::class,
            'course_type' => CourseType::class,
            'rating' => 'decimal:2',
        ];
    }

    public function detail(): HasOne
    {
        return $this->hasOne(CourseDetail::class);
    }

    public function learnItems(): HasMany
    {
        return $this->hasMany(CourseLearnItem::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(CourseFaq::class)->orderBy('sort_order');
    }

    public function tags(): HasMany
    {
        return $this->hasMany(CourseTag::class)->orderBy('sort_order');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class)->orderBy('sort_order');
    }
}
