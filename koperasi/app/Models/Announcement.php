<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = ['user_id', 'title', 'content', 'image', 'video_url', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Ubah berbagai format link YouTube menjadi URL embed.
     * Mendukung: youtube.com/watch?v=ID, youtu.be/ID, youtube.com/embed/ID
     */
    public function embedUrl(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        $pattern = '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $this->video_url, $m)
            ? 'https://www.youtube.com/embed/' . $m[1]
            : null;
    }
}
