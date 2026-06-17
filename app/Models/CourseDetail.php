<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseDetail extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'course_id';

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'course_id',
        'intro_video_url',
        'extended_description',
        'instructor_name',
        'instructor_role',
        'instructor_avatar',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
