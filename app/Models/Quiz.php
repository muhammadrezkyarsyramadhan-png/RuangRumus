<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quiz extends Model
{
    protected $fillable = [
        'subject_id',
        'title',
        'link',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function googleFormEmbedUrl(): ?string
    {
        $scheme = parse_url($this->link, PHP_URL_SCHEME);
        $host = parse_url($this->link, PHP_URL_HOST);
        $path = parse_url($this->link, PHP_URL_PATH);

        if (! is_string($scheme) || strtolower($scheme) !== 'https' || ! is_string($host) || ! is_string($path)) {
            return null;
        }

        $host = strtolower($host);
        $isShortGoogleFormLink = $host === 'forms.gle'
            && preg_match('~^/[a-zA-Z0-9_-]+/?$~', $path) === 1;
        $isGoogleFormsResponseLink = $host === 'docs.google.com'
            && preg_match('~^/forms/d/(?:e/)?[^/]+/viewform$~', $path) === 1;

        if ($isShortGoogleFormLink) {
            return $this->link;
        }

        if (! $isGoogleFormsResponseLink) {
            return null;
        }

        $query = parse_url($this->link, PHP_URL_QUERY);
        if (is_string($query)) {
            parse_str($query, $queryParameters);

            if (($queryParameters['embedded'] ?? null) === 'true') {
                return $this->link;
            }
        }

        return $this->link.(str_contains($this->link, '?') ? '&' : '?').'embedded=true';
    }
}
