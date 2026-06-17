<?php

namespace App\Actions\Admin;

use App\Models\Booklet;
use Illuminate\Support\Facades\DB;

class UpsertBookletAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(?Booklet $booklet, array $data): Booklet
    {
        return DB::transaction(function () use ($booklet, $data) {
            $booklet = $booklet ?? new Booklet;
            $booklet->fill([
                'slug' => $data['slug'],
                'title' => $data['title'],
                'image' => $data['image'] ?? null,
                'grade' => $data['grade'] ?? null,
                'price_toman' => $data['price_toman'],
                'description' => $data['description'] ?? null,
            ]);
            $booklet->save();

            $booklet->previewImages()->delete();
            foreach (array_values($data['preview_images'] ?? []) as $index => $path) {
                $booklet->previewImages()->create([
                    'image_path' => $path,
                    'sort_order' => $index,
                ]);
            }

            return $booklet->fresh('previewImages');
        });
    }
}
