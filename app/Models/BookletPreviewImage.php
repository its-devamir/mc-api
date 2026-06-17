<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookletPreviewImage extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'booklet_id',
        'image_path',
        'sort_order',
    ];

    public function booklet(): BelongsTo
    {
        return $this->belongsTo(Booklet::class);
    }
}
