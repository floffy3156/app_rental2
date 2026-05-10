<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('no_ktp')->after('nomer_wa');
            $table->string('jaminan')->after('no_ktp');
            $table->boolean('pbb_asli')->default(false)->after('jaminan');
            $table->enum('status', ['pending', 'paid', 'confirmed', 'cancelled'])->default('pending')->after('pbb_asli');
            $table->string('va_number')->nullable()->after('status');
            $table->foreignId('user_id')->nullable()->constrained()->after('va_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
