<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bantuan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_bantuan');
            $table->text('deskripsi')->nullable();
            $table->decimal('max_pinjaman', 15, 2)->default(0);
            $table->decimal('min_pinjaman', 15, 2)->default(0);
            $table->float('bunga_persen')->default(0);
            $table->integer('max_tenor')->default(12);
            $table->text('syarat')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bantuan');
    }
};
