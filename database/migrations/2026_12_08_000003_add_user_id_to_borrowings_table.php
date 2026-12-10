<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('book_id')
                ->constrained('users')
                ->nullOnDelete();
        });

        // Match older borrowing records to existing accounts by email where possible.
        foreach (DB::table('borrowings')->whereNotNull('borrower_email')->get() as $borrowing) {
            $userId = DB::table('users')->where('email', $borrowing->borrower_email)->value('id');
            if ($userId) {
                DB::table('borrowings')->where('id', $borrowing->id)->update(['user_id' => $userId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
