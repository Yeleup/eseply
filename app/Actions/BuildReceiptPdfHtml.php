<?php

namespace App\Actions;

use App\Models\Receipt;
use App\Support\ReceiptPdfImages;
use RuntimeException;

/**
 * The HTML of one receipt for its PDF (Kaspi `getreceipt`): the same
 * template of the organization as the print of one receipt
 * (BuildReceiptPrintViewData), but always the one copy «Для абонента», and
 * self-contained — the CSS of the template and the A5 print styles
 * (resources/css/receipt.css) inside, every picture inside as a `data:` URI,
 * no buttons and no script of the print page.
 */
class BuildReceiptPdfHtml
{
    public function __construct(
        private readonly BuildReceiptPrintViewData $buildReceiptPrintViewData,
    ) {}

    public function handle(Receipt $receipt): string
    {
        $viewData = $this->buildReceiptPrintViewData->handle($receipt, subscriberCopyOnly: true);

        $html = view('receipts.pdf', [
            ...$viewData,
            'printCss' => self::printCss(),
        ])->render();

        return ReceiptPdfImages::embed($html);
    }

    /**
     * The print styles of the receipt sheet, as the print page has them from
     * the application CSS.
     */
    private static function printCss(): string
    {
        $css = file_get_contents(resource_path('css/receipt.css'));

        if ($css === false) {
            throw new RuntimeException('Не прочитаны стили печати квитанции resources/css/receipt.css.');
        }

        return $css;
    }
}
