<?php

namespace App\Support;

use Dom\Comment;
use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;

/**
 * Allow-list HTML sanitizer for lesson, scenario and inbox-email HTML written by trainers.
 *
 * Even trusted staff accounts can be phished (the 2020 Twitter case), so the HTML they save is
 * cleaned before it is stored: <script>, <iframe>, forms, event handlers (onclick=...), inline
 * styles and javascript: URLs are removed. Learners therefore can never receive stored XSS.
 * Uses PHP 8.4's HTML5 parser (Dom\HTMLDocument).
 */
final class HtmlSanitizer
{
    /** Tags that are kept (with their allowed attributes). */
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'small', 'mark', 'sub', 'sup', 'code', 'pre', 'kbd', 'blockquote',
        'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'dl', 'dt', 'dd',
        'span', 'div', 'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
    ];

    /** Dangerous tags that are removed together with everything inside them. */
    private const REMOVE_WITH_CONTENT = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input', 'button',
        'textarea', 'select', 'option', 'link', 'meta', 'base', 'svg', 'math', 'template', 'noscript',
        'audio', 'video', 'source', 'track', 'canvas', 'title', 'head',
    ];

    private const ALLOWED_ATTRIBUTES = [
        'class', 'title', 'alt', 'src', 'href', 'data-href', 'colspan', 'rowspan', 'width', 'height', 'aria-hidden', 'aria-label',
    ];

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $document = HTMLDocument::createFromString(
            '<!DOCTYPE html><html><head></head><body>'.$html.'</body></html>',
            LIBXML_NOERROR,
            'UTF-8',
        );

        $body = $document->body;
        self::cleanChildren($body);

        return trim($body->innerHTML);
    }

    private static function cleanChildren(Node $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof Comment) {
                $node->remove();

                continue;
            }

            if (! $node instanceof Element) {
                continue; // text is escaped automatically when serialized
            }

            $tag = strtolower($node->localName);

            if (in_array($tag, self::REMOVE_WITH_CONTENT, true)) {
                $node->remove();

                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unknown tag: keep its (cleaned) content, drop the tag itself.
                self::cleanChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $node->remove();

                continue;
            }

            foreach (iterator_to_array($node->attributes) as $attribute) {
                $name = strtolower($attribute->name);

                if (! in_array($name, self::ALLOWED_ATTRIBUTES, true)) {
                    $node->removeAttribute($attribute->name);
                } elseif (in_array($name, ['href', 'src'], true) && ! self::isSafeUrl($attribute->value, $name)) {
                    $node->removeAttribute($attribute->name);
                }
            }

            if ($tag === 'a' && $node->hasAttribute('href')) {
                $node->setAttribute('rel', 'noopener noreferrer nofollow');
            }

            self::cleanChildren($node);
        }
    }

    /** Only http(s), site-relative and bundled-image URLs; never javascript:, data: or vbscript:. */
    private static function isSafeUrl(string $url, string $attribute): bool
    {
        $url = preg_replace('/[\x00-\x20]+/', '', $url); // defeats "java script:" and similar tricks

        if ($url === '' || str_starts_with($url, '//')) {
            return false;
        }

        if (str_starts_with($url, '/') || preg_match('#^images/#i', $url) || preg_match('#^https?://#i', $url)) {
            return true;
        }

        return $attribute === 'href' && (str_starts_with($url, '#') || preg_match('#^mailto:#i', $url) === 1);
    }
}
