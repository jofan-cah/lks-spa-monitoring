<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticketings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('umkm_id')->constrained('umkm');
            $table->foreignUuid('bantuan_id')->constrained('bantuan');
            $table->foreignUuid('surveyor_id')->nullable()->constrained('users');
            $table->foreignUuid('admin_id')->nullable()->constrained('users');
            $table->decimal('nominal_diajukan', 15, 2)->default(0);
            $table->integer('tenor_bulan')->default(1);
            $table->decimal('cicilan_perbulan', 15, 2)->default(0);
            $table->decimal('total_bayar', 15, 2)->default(0);
            // status: pending, survey, reviewed, approved, rejected, disbursed
            $table->string('status')->default('pending');
            // survey fields
            $table->text('kondisi_usaha')->nullable();
            $table->decimal('omzet_aktual', 15, 2)->nullable();
            $table->decimal('aset_usaha', 15, 2)->nullable();
            $table->string('rekomendasi')->nullable(); // layak, tidak_layak
            $table->text('catatan_survey')->nullable();
            $table->string('foto_survey_ktp')->nullable();
            $table->string('foto_survey_rumah')->nullable();
            $table->string('foto_survey_usaha')->nullable();
            $table->date('tgl_survey')->nullable();
            // admin fields
            $table->text('catatan_admin')->nullable();
            $table->date('tgl_approval')->nullable();
            $table->date('tgl_pencairan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticketings');
    }
};
