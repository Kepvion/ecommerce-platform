<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'file_name',
        'file_path',
        'webp_path',
        'file_type',
        'file_size',
        'width',
        'height',
        'folder',
    ];

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->file_path, 'http')) {
            return $this->file_path;
        }
        return asset('storage/' . $this->file_path);
    }

    public function getWebpUrlAttribute(): ?string
    {
        if ($this->webp_path) {
            return asset('storage/' . $this->webp_path);
        }
        return null;
    }
}