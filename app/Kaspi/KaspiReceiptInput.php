<?php

namespace App\Kaspi;

use Illuminate\Http\Request;

/**
 * Parameters of one Kaspi `getreceipt` request — `txn_id` and `account`, no
 * `command` — checked exactly as they arrived, as those of `check` and `pay`
 * (KaspiInput::parameters()): a repeated or an array parameter is an error,
 * nothing is trimmed and leading zeros of the account stay.
 *
 * The answer carries `txn_id` as a JSON number, digits as they came, so it is
 * an integer of up to 18 digits without leading zeros. Other parameters are
 * ignored.
 */
final readonly class KaspiReceiptInput
{
    private const string TXN_ID_PATTERN = '/\A(0|[1-9][0-9]{0,17})\z/';

    /**
     * @param  string  $responseTxnId  The txn_id to echo: as it came, or "" when missing, invalid, repeated or an array.
     * @param  string|null  $error  Which rule failed; null for a valid request.
     */
    private function __construct(
        public string $responseTxnId,
        public ?string $error = null,
        public string $account = '',
    ) {}

    public static function fromRequest(Request $request): self
    {
        [$parameters, $isMalformed] = KaspiInput::parameters($request);

        $responseTxnId = is_string($parameters['txn_id'] ?? null) && preg_match(self::TXN_ID_PATTERN, $parameters['txn_id']) === 1
            ? $parameters['txn_id']
            : '';

        if ($isMalformed) {
            return new self($responseTxnId, 'repeated_or_array_parameter');
        }

        if ($responseTxnId === '') {
            return new self($responseTxnId, 'txn_id');
        }

        $account = $parameters['account'] ?? null;

        if (! is_string($account) || preg_match(KaspiInput::ACCOUNT_PATTERN, $account) !== 1) {
            return new self($responseTxnId, 'account');
        }

        return new self($responseTxnId, account: $account);
    }

    /**
     * The txn_id to echo for a request rejected before it is parsed in full.
     */
    public static function responseTxnIdOf(Request $request): string
    {
        return self::fromRequest($request)->responseTxnId;
    }

    public function isValid(): bool
    {
        return $this->error === null;
    }
}
