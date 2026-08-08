<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

final class SafeHtml
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 'small', 'mark',
        'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'blockquote',
        'pre', 'code', 'a', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'div', 'span',
    ];

    private const GLOBAL_ATTRIBUTES = ['class'];
    private const TAG_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan'],
    ];

    public static function render(?string $content): string
    {
        $content = trim((string)$content);
        if ($content === '') {
            return '';
        }

        if ($content === strip_tags($content)) {
            return nl2br(htmlspecialchars($content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        }

        if (!class_exists(DOMDocument::class)) {
            return nl2br(htmlspecialchars(strip_tags($content), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="utf-8" ?><div id="safe-html-root">' . $content . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('safe-html-root');
        if (!$root) {
            return nl2br(htmlspecialchars(strip_tags($content), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        }

        self::sanitizeChildren($root);

        $html = '';
        foreach ($root->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button'], true)) {
                    $parent->removeChild($child);
                    continue;
                }

                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $allowedAttributes = array_merge(
                self::GLOBAL_ATTRIBUTES,
                self::TAG_ATTRIBUTES[$tag] ?? []
            );

            foreach (iterator_to_array($child->attributes) as $attribute) {
                $name = strtolower($attribute->name);
                if (!in_array($name, $allowedAttributes, true)) {
                    $child->removeAttribute($attribute->name);
                }
            }

            if ($tag === 'a') {
                self::sanitizeLink($child);
            }

            self::sanitizeChildren($child);
        }
    }

    private static function sanitizeLink(DOMElement $link): void
    {
        $href = trim($link->getAttribute('href'));
        if ($href !== '' && !preg_match('#^(https?://|mailto:|/|\#)#i', $href)) {
            $link->removeAttribute('href');
        }

        if ($link->getAttribute('target') === '_blank') {
            $link->setAttribute('rel', 'noopener noreferrer');
        } else {
            $link->removeAttribute('target');
        }
    }
}
