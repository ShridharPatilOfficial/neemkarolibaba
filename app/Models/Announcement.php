<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class Announcement extends Model
{
    protected $table = 'announcements';

    protected $fillable = ['tag', 'short_name', 'photo', 'description', 'expiry_date', 'is_active'];

    protected $casts = [
        'expiry_date' => 'date',
        'is_active'   => 'boolean',
    ];

    /**
     * Tag options. The array key is what gets stored in the `tag` column.
     * Colours are applied inline, so no CSS rebuild is needed to add a tag.
     */
    public static function tags(): array
    {
        return [
            'NEW'       => ['label' => 'New',       'color' => '#f97316', 'icon' => 'fa-star'],
            'UPCOMING'  => ['label' => 'Upcoming',  'color' => '#8b5cf6', 'icon' => 'fa-calendar-days'],
            'UPDATE'    => ['label' => 'Update',    'color' => '#0ea5e9', 'icon' => 'fa-arrows-rotate'],
            'EVENT'     => ['label' => 'Event',     'color' => '#10b981', 'icon' => 'fa-calendar-check'],
            'NOTICE'    => ['label' => 'Notice',    'color' => '#eab308', 'icon' => 'fa-bullhorn'],
            'IMPORTANT' => ['label' => 'Important', 'color' => '#ef4444', 'icon' => 'fa-triangle-exclamation'],
        ];
    }

    /**
     * Today's date in India. The app clock runs on UTC, but admins pick
     * expiry dates in IST, so an item expiring "today" must stay visible
     * until midnight IST.
     */
    public static function todayIst(): string
    {
        return now('Asia/Kolkata')->toDateString();
    }

    /** Active and not yet expired (an item expiring today is still shown). */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_active', true)
                     ->where('expiry_date', '>=', static::todayIst());
    }

    /**
     * Items for the scrolling ticker, newest first.
     * Returns an empty list instead of breaking every page if the
     * table has not been created yet.
     */
    public static function forTicker(): Collection
    {
        try {
            return static::live()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(20)
                ->get();
        } catch (QueryException) {
            return collect();
        }
    }

    /**
     * Clean the rich-text description (safe formatting + clickable links).
     * The logic lives in App\Support\RichText so other pages can share it.
     */
    public static function cleanDescription(?string $html): ?string
    {
        return RichText::clean($html);
    }

    /** Description ready to display: cleaned, with plain URLs made clickable (also fixes older records). */
    public function getDescriptionHtmlAttribute(): ?string
    {
        return static::cleanDescription($this->description);
    }

    public function getTagInfoAttribute(): array
    {
        return static::tags()[$this->tag] ?? static::tags()['NEW'];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        return str_starts_with($this->photo, 'http') ? $this->photo : asset('storage/' . $this->photo);
    }

    /** Plain-text snippet of the description for the compact list cards. */
    public function getPreviewAttribute(): ?string
    {
        if (!$this->description) {
            return null;
        }
        // Put a space where paragraphs/lines/list items end so words don't run together.
        $text = strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>'], ' ', $this->description));
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES, 'UTF-8')));

        return $text === '' ? null : \Illuminate\Support\Str::limit($text, 260);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date !== null
            && $this->expiry_date->toDateString() < static::todayIst();
    }
}
