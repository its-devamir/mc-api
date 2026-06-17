<?php

namespace App\Models;

use App\Enums\Grade;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booklet extends Model
{
    use HasUuids, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'slug',
        'title',
        'image',
        'grade',
        'price_toman',
        'description',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'grade' => Grade::class,
            'price_toman' => 'integer',
        ];
    }

    public function previewImages(): HasMany
    {
        return $this->hasMany(BookletPreviewImage::class)->orderBy('sort_order');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(BookletPurchase::class);
    }
}
