<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_name',
        'template_slug',
        'preview_image',
        'is_premium',
        'status'
    ];

    public function getPreviewImageUrlAttribute(): string
    {
        $path = (string) $this->preview_image;

        if ($path === '') {
            return asset('Template/template1.jpg');
        }

        // Keep uploaded storage paths unchanged.
        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        // Seeded/static images may use `templates/`; map them to `Template/`.
        if (str_starts_with($path, 'templates/')) {
            $path = 'Template/'.basename($path);
        }

        return asset($path);
    }
}
