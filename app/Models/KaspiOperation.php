<?php

namespace App\Models;

use App\Kaspi\KaspiCommand;
use App\Kaspi\KaspiOperationState;
use Database\Factories\KaspiOperationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One Kaspi operation of the journal: a `pay` is the Kaspi number of an
 * organization, a `check` the pair of the number and the account.
 *
 * The canonical data — subscriber, account, sum and Kaspi date — are written
 * once by the first accepted request and never change: a payment is always
 * posted from them, never from a repeated request.
 *
 * `holds_txn_id` is true on the row that holds the number for its command —
 * every `pay` and the first `check` of a number — and NULL on later `check`
 * rows of the number with other accounts: a unique index on it keeps one
 * command per number in the organization.
 */
#[Fillable([
    'organization_id',
    'command',
    'txn_id',
    'holds_txn_id',
    'client_id',
    'account',
    'sum',
    'txn_date',
    'debt',
    'received_at',
    'state',
    'state_reason',
    'last_result',
    'response',
    'payment_id',
    'posted_at',
    'retries_count',
    'last_retry_at',
    'retry_mismatch',
])]
class KaspiOperation extends Model
{
    /** @use HasFactory<KaspiOperationFactory> */
    use HasFactory;

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function isPay(): bool
    {
        return $this->command === KaspiCommand::Pay;
    }

    /**
     * Whether the Kaspi number of this `check` came with another account too,
     * in the same organization: `number_has_other_account` of the scope below.
     */
    public function numberHasOtherAccount(): bool
    {
        return $this->command === KaspiCommand::Check && (bool) $this->getAttribute('number_has_other_account');
    }

    /**
     * Select `number_has_other_account`: another row of the organization has
     * the same Kaspi number and another account. One lookup per row by the
     * unique index (organization, txn_id, account).
     *
     * @param  Builder<KaspiOperation>  $query
     * @return Builder<KaspiOperation>
     */
    public function scopeWithNumberHasOtherAccount(Builder $query): Builder
    {
        return $query->addSelect([
            'number_has_other_account' => self::query()
                ->from('kaspi_operations', 'same_number')
                ->selectRaw('1')
                ->whereColumn('same_number.organization_id', 'kaspi_operations.organization_id')
                ->whereColumn('same_number.txn_id', 'kaspi_operations.txn_id')
                ->whereColumn('same_number.account', '<>', 'kaspi_operations.account')
                ->limit(1),
        ]);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'command' => KaspiCommand::class,
            'holds_txn_id' => 'boolean',
            'state' => KaspiOperationState::class,
            'sum' => 'decimal:2',
            'debt' => 'decimal:2',
            'txn_date' => 'datetime',
            'received_at' => 'datetime',
            'posted_at' => 'datetime',
            'posting_attempted_at' => 'datetime',
            'last_retry_at' => 'datetime',
            'last_result' => 'integer',
            'retries_count' => 'integer',
            'retry_mismatch' => 'boolean',
        ];
    }
}
