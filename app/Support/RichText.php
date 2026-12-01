<?php

namespace App\Support;

/**
 * Cleans rich-text HTML written in the admin editor before it is shown:
 *  - keeps only the formatting the editor produces (bold, italic, lists, links…)
 *  - removes every attribute except safe link targets (http/https/mailto/tel)
 *  - turns plain URLs into clickable links that open in a new tab
 *
 * Used for announcements and for the details popup on Events,
 * Our Activities and Future Plan.
 */
class RichText
{
    public static function clean(?string $html): ?string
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
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="rt-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $doc->encoding = 'UTF-8';
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = (new \DOMXPath($doc))->query('//div[@id="rt-root"]')->item(0);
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
        $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ol', 'ul', 'li', 'a', 'span', 'h2', 'h3'];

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
}
