<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A row of the Kaspi journal is no longer one per number: a `pay` is still the
 * Kaspi number, but a `check` is the pair of the number and the account, so a
 * check of a known number with another account gets a row and an answer of its
 * own (#50).
 *
 * The unique (organization, txn_id) gives way to two:
 *
 * - (organization, txn_id, account): no two `check` rows of one pair, no two
 *   `pay` rows of one number and account;
 * - (organization, txn_id, holds_txn_id): the row that holds the number for its
 *   command — every `pay` and the first `check` of a number — is one per number,
 *   so no second `pay` of a number, and no `check` and `pay` of one number,
 *   ever appear, concurrent requests included. Later `check` rows of the number
 *   with other accounts hold nothing (NULL), and a unique index lets any number
 *   of NULLs through.
 *
 * Every saved row was the only row of its number, so it holds its number: the
 * column is added with the default 1, and no saved row is changed otherwise.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kaspi_operations', function (Blueprint $table) {
            $table->boolean('holds_txn_id')->nullable()->default(true)->after('txn_id');
        });

        Schema::table('kaspi_operations', function (Blueprint $table) {
            $table->unique(['organization_id', 'txn_id', 'account'], 'kaspi_operations_org_txn_account_unique');
            $table->unique(['organization_id', 'txn_id', 'holds_txn_id'], 'kaspi_operations_org_txn_holder_unique');
            $table->dropUnique('kaspi_operations_org_txn_unique');
        });
    }

    /**
     * Reverse the migrations: possible only while every number has one row.
     */
    public function down(): void
    {
        Schema::table('kaspi_operations', function (Blueprint $table) {
            $table->unique(['organization_id', 'txn_id'], 'kaspi_operations_org_txn_unique');
            $table->dropUnique('kaspi_operations_org_txn_holder_unique');
            $table->dropUnique('kaspi_operations_org_txn_account_unique');
        });

        Schema::table('kaspi_operations', function (Blueprint $table) {
            $table->dropColumn('holds_txn_id');
        });
    }
};
