<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->constrained('customers');
            $table->string('nama_usaha');
            $table->string('jenis_usaha');
            $table->string('sektor_usaha')->nullable();
            $table->text('alamat_usaha')->nullable();
            $table->decimal('omzet_perbulan', 15, 2)->default(0);
            $table->string('foto_usaha')->nullable();
            $table->string('foto_ijin_usaha')->nullable();
            $table->string('foto_dalam_usaha')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
