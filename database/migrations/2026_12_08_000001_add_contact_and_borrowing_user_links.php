<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('contact_number', 30)->nullable()->after('email');
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('book_id')->constrained('users')->nullOnDelete();
            $table->foreignId('acknowledged_by')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->string('borrower_contact_number', 30)->nullable()->after('borrower_email');
            $table->string('returned_by')->nullable()->after('return_date');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('acknowledged_by');
            $table->dropColumn(['borrower_contact_number', 'returned_by']);
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('contact_number'));
    }
};
