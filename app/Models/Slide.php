<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Slide extends Model
{
    protected $fillable = [
        'subtopic_id', 'title', 'type', 'content',
        'latex_formula',
        'formula_image_url', 'formula_image_caption',
        'illustration_image_url', 'illustration_image_caption',
        'steps', 'note', 'status', 'sort_order',
    ];

    protected $casts = [
        'steps' => 'array',
    ];

    public function subtopic(): BelongsTo
    {
        return $this->belongsTo(Subtopic::class);
    }

    public function imageUrl(string $kind): ?string
    {
        $path = $kind === 'formula' ? $this->formula_image_url : $this->illustration_image_url;

        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return route('slides.image', [$this, $kind]).'?v='.substr(sha1($path), 0, 12);
    }
}
