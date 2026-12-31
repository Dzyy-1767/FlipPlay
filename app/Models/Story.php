<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'aura',
        'genres',
        'episodes',
        'score',
        'synopsis',
        'external_url',
        'poster_path',
        'poster_original_name',
        'poster_mime',
        'poster_size',
        'attachment_path',
        'attachment_original_name',
        'attachment_mime',
        'attachment_size',
    ];

    protected $appends = [
        'poster_url',
        'has_attachment',
        'attachment_download_url',
    ];

    protected function casts(): array
    {
        return [
            'genres' => 'array',
            'episodes' => 'integer',
            'score' => 'float',
            'poster_size' => 'integer',
            'attachment_size' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function collectors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'story_user_collection')->withTimestamps();
    }

    public function getPosterUrlAttribute(): string
    {
        return '/storage/'.ltrim($this->poster_path, '/');
    }

    public function getHasAttachmentAttribute(): bool
    {
        return ! empty($this->attachment_path);
    }

    public function getAttachmentDownloadUrlAttribute(): ?string
    {
        if (! $this->attachment_path) {
            return null;
        }

        return '/api/stories/'.$this->id.'/attachment';
    }
}
