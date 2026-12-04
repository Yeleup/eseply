<?php

namespace App\Kaspi;

use InvalidArgumentException;

/**
 * Answers to Kaspi `getreceipt`, as in the sample of the protocol of
 * receipts: JSON in UTF-8, `txn_id` a number with the digits as they came
 * ("" when it is missing or invalid), `result` a number — 0 with the PDF in
 * `data` and its `filename`, or 1 with a comment and nothing more; the
 * protocol of receipts has no other code.
 *
 * Sent with the headers of every Kaspi answer (KaspiResponse::http()).
 */
final class KaspiReceiptResponse
{
    public const string SENT_COMMENT = 'Квитанция сформирована!';

    public const string NOT_FOUND_COMMENT = 'Квитанция не найдена';

    public const string FAILED_COMMENT = 'Ошибка формирования квитанции!';

    public static function sent(string $txnId, string $pdfBase64, string $filename): string
    {
        return '{"txn_id":'.self::txnId($txnId)
            .',"result":0'
            .',"comment":'.self::string(self::SENT_COMMENT)
            .',"data":'.self::string($pdfBase64)
            .',"filename":'.self::string($filename)
            .'}';
    }

    /**
     * Every refusal: the sender, the uid, the switch, the parameters, the
     * subscriber, no receipt.
     */
    public static function notFound(string $txnId): string
    {
        return '{"txn_id":'.self::txnId($txnId).',"result":1,"comment":'.self::string(self::NOT_FOUND_COMMENT).'}';
    }

    /**
     * The PDF could not be made: the HTML, Gotenberg, an answer that is no
     * PDF, the deadline, any other failure.
     */
    public static function failed(string $txnId): string
    {
        return '{"txn_id":'.self::txnId($txnId).',"result":1,"comment":'.self::string(self::FAILED_COMMENT).'}';
    }

    /**
     * The txn_id as a JSON number, its digits as they came, or "".
     */
    private static function txnId(string $txnId): string
    {
        if ($txnId === '') {
            return '""';
        }

        if (preg_match('/\A(0|[1-9][0-9]{0,17})\z/', $txnId) !== 1) {
            throw new InvalidArgumentException('txn_id для Kaspi должен быть целым числом до 18 цифр без ведущих нулей.');
        }

        return $txnId;
    }

    private static function string(string $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }
}
