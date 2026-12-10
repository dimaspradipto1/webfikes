<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kalender_kategoris')) {
            Schema::create('kalender_kategoris', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('warna', 20)->default('#823ca2');
                $table->integer('urutan')->default(0);
                $table->boolean('is_locked')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kalender_akademiks')) {
            Schema::create('kalender_akademiks', function (Blueprint $table) {
                $table->id();
                $table->string('tahun_akademik', 50);
                $table->date('gasal_mulai');
                $table->date('gasal_selesai');
                $table->date('genap_mulai');
                $table->date('genap_selesai');
                $table->boolean('is_active')->default(true);
                $table->boolean('is_default')->default(false);
                $table->string('file_pdf')->nullable();
                $table->string('link_pdf', 500)->nullable();
                $table->string('link_english', 500)->nullable();
                $table->longText('keterangan')->nullable();
                $table->json('jadwal_rutin')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kalender_kegiatans')) {
            Schema::create('kalender_kegiatans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kalender_akademik_id')->constrained('kalender_akademiks')->cascadeOnDelete();
                $table->foreignId('kalender_kategori_id')->nullable()->constrained('kalender_kategoris')->nullOnDelete();
                $table->string('semester', 20)->default('gasal'); // gasal | genap | semua
                $table->string('judul');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai');
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kalender_kegiatans');
        Schema::dropIfExists('kalender_akademiks');
        Schema::dropIfExists('kalender_kategoris');
    }
};
