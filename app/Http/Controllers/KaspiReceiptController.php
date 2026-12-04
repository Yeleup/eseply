<?php

namespace App\Http\Controllers;

use App\Kaspi\KaspiActivity;
use App\Kaspi\KaspiDeadline;
use App\Kaspi\KaspiReceiptGateway;
use App\Kaspi\KaspiReceiptInput;
use App\Kaspi\KaspiReceiptResponse;
use App\Kaspi\KaspiResponse;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Throwable;

/**
 * `GET /kaspi/{uid}/getreceipt`: the PDF of the subscriber's latest receipt
 * for Kaspi (protocol of receipts).
 *
 * Every answer is JSON with HTTP 200: result 0 with the PDF, or result 1 —
 * «Квитанция не найдена» for any refusal, «Ошибка формирования квитанции!»
 * when the PDF could not be made. The time of the answer is bounded by
 * `kaspi.receipt.response_seconds` from the moment the request came in.
 */
class KaspiReceiptController extends Controller
{
    public function __invoke(Request $request, string $uid, KaspiReceiptGateway $gateway): Response
    {
        // The moment the request came in, before any work: the target time
        // and the statistics count from it.
        $receivedAt = now()->toImmutable();
        $deadline = KaspiDeadline::in((float) config('kaspi.receipt.response_seconds'));
        $input = KaspiReceiptInput::fromRequest($request);
        $organization = null;

        try {
            $organization = Str::isUuid($uid)
                ? Organization::query()->where('kaspi_uid', $uid)->first()
                : null;

            $body = $organization instanceof Organization
                ? $gateway->answer($organization, $input, $deadline)
                : KaspiReceiptResponse::notFound($input->responseTxnId);
        } catch (Throwable $exception) {
            // The database included: any failure is result 1, never a page of an error.
            report($exception);

            $body = KaspiReceiptResponse::failed($input->responseTxnId);
        }

        try {
            if ($organization instanceof Organization) {
                KaspiActivity::record($organization, KaspiResponse::resultOf($body), $receivedAt, $deadline);
            }
        } finally {
            $this->restore($deadline);
        }

        return KaspiResponse::http($body);
    }

    private function restore(KaspiDeadline $deadline): void
    {
        try {
            $deadline->restore();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
