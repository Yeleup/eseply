<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Puts every picture of a receipt inside its HTML as a `data:` URI, read from
 * the `public` disk, for the PDF: Chromium in Gotenberg loads no address.
 *
 * Both sources are taken: the logo and the QR (`{{logo}}`, `{{qr}}`), whose
 * `<img>` the code puts in after the sanitizer with the full address of the
 * site (`APP_URL/storage/...`), and pictures written in the template itself
 * as `/storage/...` — the only source ReceiptTemplateHtmlSanitizer keeps. A
 * picture whose file is not there, or which is not a picture, is left out,
 * and so is any other source.
 */
final class ReceiptPdfImages
{
    public static function embed(string $html): string
    {
        return (string) preg_replace_callback(
            '/<img\b[^>]*>/i',
            fn (array $matches): string => self::embedImage($matches[0]),
            $html,
        );
    }

    private static function embedImage(string $tag): string
    {
        if (preg_match('/\ssrc="([^"]*)"/i', $tag, $matches, PREG_OFFSET_CAPTURE) !== 1) {
            return '';
        }

        $path = self::path(html_entity_decode($matches[1][0], ENT_QUOTES | ENT_HTML5));
        $dataUri = $path === null ? null : self::dataUri($path);

        if ($dataUri === null) {
            return '';
        }

        return substr_replace($tag, ' src="'.$dataUri.'"', $matches[0][1], strlen($matches[0][0]));
    }

    /**
     * The path on the `public` disk of an address of that disk, or null.
     */
    private static function path(string $source): ?string
    {
        $diskUrl = rtrim(Storage::disk(ReceiptTemplateImageStorage::disk())->url(''), '/').'/';

        $path = match (true) {
            str_starts_with($source, $diskUrl) => substr($source, strlen($diskUrl)),
            str_starts_with($source, '/storage/') => substr($source, strlen('/storage/')),
            default => null,
        };

        if (
            $path === null
            || $path === ''
            || str_contains($path, '..')
            || str_contains($path, '%')
            || str_contains($path, '\\')
            || str_contains($path, '?')
            || str_contains($path, '#')
        ) {
            return null;
        }

        return ltrim($path, '/');
    }

    private static function dataUri(string $path): ?string
    {
        $disk = Storage::disk(ReceiptTemplateImageStorage::disk());

        if (! $disk->fileExists($path)) {
            return null;
        }

        $mimeType = $disk->mimeType($path);
        $contents = $disk->get($path);

        if (! is_string($mimeType) || ! str_starts_with($mimeType, 'image/') || ! is_string($contents) || $contents === '') {
            return null;
        }

        return 'data:'.$mimeType.';base64,'.base64_encode($contents);
    }
}
