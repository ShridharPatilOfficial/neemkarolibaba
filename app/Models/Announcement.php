<?php

namespace App\Models;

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
     * Clean the rich-text description:
     *  - keeps only the formatting the admin editor produces (bold, italic, lists, links…)
     *  - removes every attribute except safe link targets (http/https/mailto/tel)
     *  - turns plain URLs into clickable links that open in a new tab
     */
    public static function cleanDescription(?string $html): ?string
    {
        $html = trim((string) $html);
        if ($html === '' || $html === '<p><br></p>') {
            return null;
        }

        // Fallback if the PHP DOM extension is unavailable: formatting only, no links.
        if (!class_exists(\DOMDocument::class)) {
            $plain = trim(strip_tags($html, '<p><br><strong><b><em><i><u><s><ol><ul><li>'));
            return $plain === '' ? null : $plain;
        }

        $previous = libxml_use_internal_errors(true);
        $doc = new \DOMDocument('1.0', 'UTF-8');
        // The encoding hint keeps Marathi/Hindi text intact.
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="an-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $doc->encoding = 'UTF-8';
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = (new \DOMXPath($doc))->query('//div[@id="an-root"]')->item(0);
        if (!$root) {
            return null;
        }

        static::sanitizeNode($root);
        static::linkifyNode($root, $doc);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        $out = trim($out);

        return ($out === '' || $out === '<p><br></p>') ? null : $out;
    }

    /** Remove disallowed tags/attributes, recursively. */
    private static function sanitizeNode(\DOMNode $node): void
    {
        $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ol', 'ul', 'li', 'a', 'span'];

        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof \DOMComment || $child instanceof \DOMProcessingInstruction) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form'], true)) {
                $node->removeChild($child);
                continue;
            }

            static::sanitizeNode($child);

            $href  = $tag === 'a' ? trim($child->getAttribute('href')) : '';
            $class = $child->getAttribute('class');
            $safeLink = $tag === 'a' && preg_match('#^(https?://|mailto:|tel:)#i', $href);

            if (!in_array($tag, $allowed, true) || ($tag === 'a' && !$safeLink)) {
                // Unwrap: keep the text, drop the tag.
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attr) {
                $child->removeAttribute($attr->name);
            }
            if ($safeLink) {
                $child->setAttribute('href', $href);
                $child->setAttribute('target', '_blank');
                $child->setAttribute('rel', 'noopener noreferrer');
            }
            // Editor alignment/indent classes are harmless; keep only those.
            if ($class !== '' && preg_match('/^\s*ql-[\w-]+(\s+ql-[\w-]+)*\s*$/', $class)) {
                $child->setAttribute('class', trim($class));
            }
        }
    }

    /** Turn plain-text URLs into links (skipping text already inside a link). */
    private static function linkifyNode(\DOMNode $node, \DOMDocument $doc): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof \DOMElement) {
                if (strtolower($child->tagName) !== 'a') {
                    static::linkifyNode($child, $doc);
                }
                continue;
            }
            if (!$child instanceof \DOMText || !preg_match('~https?://~i', $child->nodeValue)) {
                continue;
            }

            $parts = preg_split('~(https?://[^\s<>"]+)~iu', $child->nodeValue, -1, PREG_SPLIT_DELIM_CAPTURE);
            $fragment = $doc->createDocumentFragment();

            foreach ($parts as $i => $part) {
                if ($part === '') {
                    continue;
                }
                if ($i % 2 === 0) {                       // ordinary text
                    $fragment->appendChild($doc->createTextNode($part));
                    continue;
                }
                // Don't swallow sentence punctuation after a URL.
                $trail = '';
                while ($part !== '' && preg_match('~[.,;:!?)\]]$~', $part)) {
                    $trail = substr($part, -1) . $trail;
                    $part  = substr($part, 0, -1);
                }
                $a = $doc->createElement('a');
                $a->setAttribute('href', $part);
                $a->setAttribute('target', '_blank');
                $a->setAttribute('rel', 'noopener noreferrer');
                $a->appendChild($doc->createTextNode($part));
                $fragment->appendChild($a);
                if ($trail !== '') {
                    $fragment->appendChild($doc->createTextNode($trail));
                }
            }

            $node->replaceChild($fragment, $child);
        }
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
