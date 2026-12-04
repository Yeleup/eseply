<?php

namespace App\Kaspi;

use Illuminate\Http\Response;
use InvalidArgumentException;

/**
 * Answers to Kaspi, byte for byte as in the samples of the task and page 6 of
 * the protocol: JSON in UTF-8, `txn_id` a string as it came, `result` a
 * number, `sum` a number with two decimals.
 *
 * `json_encode()` cannot write `4250.00` as a number, so the body is put
 * together here and only the strings go through the encoder.
 *
 * The answers to `getreceipt` (`receipt*()`) follow the sample of the
 * protocol of receipts instead: `txn_id` a number with the digits as they
 * came ("" when it is missing or invalid), `result` 0 with the PDF in `data`
 * and its `filename`, or 1 with a comment and nothing more — that protocol
 * has no other code.
 */
final class KaspiResponse
{
    public const string ERROR_COMMENT = 'Приём оплат недоступен';

    public const string NOT_FOUND_COMMENT = 'Абонент не найден';

    public const string PENDING_COMMENT = 'Платёж в обработке';

    public const string RECEIPT_SENT_COMMENT = 'Квитанция сформирована!';

    public const string RECEIPT_NOT_FOUND_COMMENT = 'Квитанция не найдена';

    public const string RECEIPT_FAILED_COMMENT = 'Ошибка формирования квитанции!';

    /**
     * «Абонент», «Долг на <date>» and «Адрес». An address that is empty or
     * only blanks sends no «Адрес» line at all: Kaspi shows the payer every
     * line it gets.
     */
    public static function checkFound(string $txnId, string $payerName, string $debt, string $debtDate, string $address): string
    {
        return '{"txn_id":'.self::string($txnId)
            .',"result":0'
            .',"sum":'.self::amount($debt)
            .',"comment":""'
            .',"fields":{'
            .'"field1":{"@name":"Абонент","#text":'.self::string($payerName).'},'
            .'"field2":{"@name":'.self::string('Долг на '.$debtDate).',"#text":'.self::string($debt).'}'
            .(trim($address) !== '' ? ',"field3":{"@name":"Адрес","#text":'.self::string($address).'}' : '')
            .'}}';
    }

    public static function checkNotFound(string $txnId): string
    {
        return '{"txn_id":'.self::string($txnId).',"result":1,"comment":'.self::string(self::NOT_FOUND_COMMENT).'}';
    }

    public static function error(string $txnId): string
    {
        return '{"txn_id":'.self::string($txnId).',"result":5,"comment":'.self::string(self::ERROR_COMMENT).'}';
    }

    public static function payPosted(string $txnId, string $prvTxnId, string $sum): string
    {
        return '{"txn_id":'.self::string($txnId)
            .',"prv_txn_id":'.self::string($prvTxnId)
            .',"result":0'
            .',"sum":'.self::amount($sum)
            .',"comment":"OK"}';
    }

    public static function payPending(string $txnId): string
    {
        return '{"txn_id":'.self::string($txnId).',"result":4,"comment":'.self::string(self::PENDING_COMMENT).'}';
    }

    public static function receiptSent(string $txnId, string $pdfBase64, string $filename): string
    {
        return '{"txn_id":'.self::receiptTxnId($txnId)
            .',"result":0'
            .',"comment":'.self::string(self::RECEIPT_SENT_COMMENT)
            .',"data":'.self::string($pdfBase64)
            .',"filename":'.self::string($filename)
            .'}';
    }

    /**
     * Every refusal of `getreceipt`: the sender, the uid, the switch, the
     * parameters, the subscriber, no receipt.
     */
    public static function receiptNotFound(string $txnId): string
    {
        return '{"txn_id":'.self::receiptTxnId($txnId).',"result":1,"comment":'.self::string(self::RECEIPT_NOT_FOUND_COMMENT).'}';
    }

    /**
     * The PDF of `getreceipt` could not be made: the HTML, Gotenberg, an
     * answer that is no PDF, the deadline, any other failure.
     */
    public static function receiptFailed(string $txnId): string
    {
        return '{"txn_id":'.self::receiptTxnId($txnId).',"result":1,"comment":'.self::string(self::RECEIPT_FAILED_COMMENT).'}';
    }

    /**
     * The `result` of a body built here.
     */
    public static function resultOf(string $body): int
    {
        return preg_match('/"result":([0-9])/', $body, $matches) === 1 ? (int) $matches[1] : 5;
    }

    public static function http(string $body): Response
    {
        return new Response($body, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    private static function string(string $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }

    /**
     * The txn_id of `getreceipt` as a JSON number, its digits as they came, or "".
     */
    private static function receiptTxnId(string $txnId): string
    {
        if ($txnId === '') {
            return '""';
        }

        if (preg_match('/\A(0|[1-9][0-9]{0,17})\z/', $txnId) !== 1) {
            throw new InvalidArgumentException('txn_id для Kaspi должен быть целым числом до 18 цифр без ведущих нулей.');
        }

        return $txnId;
    }

    private static function amount(string $value): string
    {
        if (preg_match('/\A-?[0-9]+\.[0-9]{2}\z/', $value) !== 1) {
            throw new InvalidArgumentException('Сумма для Kaspi должна быть с двумя знаками после точки.');
        }

        return $value;
    }
}
