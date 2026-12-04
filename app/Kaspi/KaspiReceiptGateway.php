<?php

namespace App\Kaspi;

use App\Actions\BuildReceiptPdfHtml;
use App\Models\Client;
use App\Models\Organization;
use App\Models\Receipt;
use App\Support\Gotenberg;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * `getreceipt` of one organization, after the sender and the uid have been
 * checked: the PDF of the subscriber's latest receipt by billing period.
 *
 * Nothing is saved or recalculated: the PDF shows the saved receipt as it is
 * at the moment of the request and is made anew every time.
 */
class KaspiReceiptGateway
{
    public function __construct(
        private readonly BuildReceiptPdfHtml $buildReceiptPdfHtml,
        private readonly Gotenberg $gotenberg,
    ) {}

    public function answer(Organization $organization, KaspiReceiptInput $input, KaspiDeadline $deadline): string
    {
        if (! $input->isValid()) {
            // Which rule failed, never the values.
            Log::info('Kaspi: запрос не прошёл проверку', [
                'organization_id' => $organization->getKey(),
                'request' => 'getreceipt',
                'rule' => $input->error,
            ]);

            return KaspiReceiptResponse::notFound($input->responseTxnId);
        }

        if (! $organization->kaspi_enabled) {
            return KaspiReceiptResponse::notFound($input->responseTxnId);
        }

        $client = $this->activeClient($organization, $input->account);
        $receipt = $client instanceof Client ? $this->latestReceipt($organization, $client) : null;

        if (! $receipt instanceof Receipt) {
            return KaspiReceiptResponse::notFound($input->responseTxnId);
        }

        try {
            $filename = self::filename($input->account, $receipt);
            $pdf = $this->pdf($receipt, $deadline);
        } catch (Throwable $exception) {
            report($exception);

            return KaspiReceiptResponse::failed($input->responseTxnId);
        }

        return KaspiReceiptResponse::sent($input->responseTxnId, base64_encode($pdf), $filename);
    }

    /**
     * The subscriber of this organization with this account, active only, as
     * in `check` and `pay`: another organization may have the same account.
     */
    private function activeClient(Organization $organization, string $account): ?Client
    {
        return Client::query()
            ->where('organization_id', $organization->getKey())
            ->where('account_number', $account)
            ->where('status', 'active')
            ->first();
    }

    /**
     * The latest saved receipt by billing period, whatever the billing type of
     * the subscriber is now.
     */
    private function latestReceipt(Organization $organization, Client $client): ?Receipt
    {
        return Receipt::query()
            ->where('organization_id', $organization->getKey())
            ->where('client_id', $client->getKey())
            ->orderByBillingPeriodDesc()
            ->orderByDesc('id')
            ->with('billingPeriod')
            ->first();
    }

    /**
     * The HTML first, then Gotenberg with what is left of the target time
     * less the reserve for finishing the answer; no call at all when no more
     * than the reserve is left.
     */
    private function pdf(Receipt $receipt, KaspiDeadline $deadline): string
    {
        $html = $this->buildReceiptPdfHtml->handle($receipt);
        $timeout = $deadline->remaining() - max(0.0, (float) config('kaspi.receipt.reserve_seconds'));

        if ($timeout <= 0.0) {
            throw new RuntimeException('Kaspi getreceipt: до целевого времени ответа осталось не больше запаса, Gotenberg не вызывается.');
        }

        return $this->gotenberg->htmlToPdf($html, $timeout);
    }

    /**
     * «<account>_<YYYYMM of the receipt's billing period> - квитанция.pdf».
     */
    private static function filename(string $account, Receipt $receipt): string
    {
        $startsOn = $receipt->billingPeriod?->starts_on;

        if ($startsOn === null) {
            throw new RuntimeException('Kaspi getreceipt: у квитанции нет расчётного месяца.');
        }

        return $account.'_'.$startsOn->format('Ym').' - квитанция.pdf';
    }
}
