<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Gotenberg — headless Chromium in its own container of the stack — turns a
 * self-contained HTML page into PDF. Its address is GOTENBERG_URL
 * (config/services.php); Chromium in it loads no external address
 * (docker-compose.yml), so everything the page shows is inside the HTML.
 */
class Gotenberg
{
    /**
     * @param  float  $timeoutSeconds  The whole call, connecting included.
     * @return string The PDF.
     *
     * @throws RuntimeException When Gotenberg cannot be reached, does not answer in time, fails or answers with no PDF.
     */
    public function htmlToPdf(string $html, float $timeoutSeconds): string
    {
        $response = Http::baseUrl(rtrim((string) config('services.gotenberg.url'), '/'))
            ->timeout($timeoutSeconds)
            ->connectTimeout($timeoutSeconds)
            ->attach('files', $html, 'index.html', ['Content-Type' => 'text/html; charset=utf-8'])
            ->post('/forms/chromium/convert/html', [
                // The page size and margins of the receipt's own print styles (A5).
                'preferCssPageSize' => 'true',
                'printBackground' => 'true',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gotenberg ответил HTTP '.$response->status().'.');
        }

        $pdf = $response->body();

        if (! str_starts_with($pdf, '%PDF-')) {
            throw new RuntimeException('Gotenberg ответил не PDF.');
        }

        return $pdf;
    }
}
