<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->string('serial_number')->unique();
            $table->enum('status', ['Available', 'Borrowed'])->default('Available');
            $table->timestamps();
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('book_copy_id')->nullable()->after('book_id')->constrained('book_copies')->nullOnDelete();
        });

        // Preserve existing stock and assign each old borrowing a physical copy.
        foreach (DB::table('books')->orderBy('id')->get() as $book) {
            $total = (int) $book->copies_total;
            $copyIds = [];
            for ($i = 1; $i <= $total; $i++) {
                $serial = 'BK-' . str_pad((string) $book->id, 4, '0', STR_PAD_LEFT) . '-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT);
                $copyIds[] = DB::table('book_copies')->insertGetId([
                    'book_id' => $book->id,
                    'serial_number' => $serial,
                    'status' => 'Available',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $active = DB::table('borrowings')->where('book_id', $book->id)->where('status', 'Borrowed')->orderBy('id')->get();
            foreach ($active as $index => $borrowing) {
                if (isset($copyIds[$index])) {
                    DB::table('borrowings')->where('id', $borrowing->id)->update(['book_copy_id' => $copyIds[$index]]);
                    DB::table('book_copies')->where('id', $copyIds[$index])->update(['status' => 'Borrowed']);
                }
            }
            DB::table('books')->where('id', $book->id)->update([
                'copies_total' => $total,
                'copies_available' => max(0, $total - $active->count()),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('book_copy_id');
        });
        Schema::dropIfExists('book_copies');
    }
};
