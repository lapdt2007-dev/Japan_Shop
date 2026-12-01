<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeBanner extends Model
{
    protected $fillable = ['title', 'link', 'images', 'sort_order'];

    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Ảnh trong DB có thể là URL đầy đủ, đường dẫn public ("/images/...")
     * hoặc đường dẫn trên disk public (ảnh admin upload -> "banners/xxx.webp").
     */
    public static function resolveImage(string $path): string
    {
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function getImageUrlsAttribute(): array
    {
        return array_values(array_map([self::class, 'resolveImage'], $this->images ?? []));
    }
}
