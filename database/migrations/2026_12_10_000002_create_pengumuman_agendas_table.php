<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengumuman_agendas')) {
            Schema::create('pengumuman_agendas', function (Blueprint $table) {
                $table->id();
                $table->string('tipe', 30)->default('pengumuman'); // pengumuman | agenda
                $table->string('judul');
                $table->string('tanggal_label')->nullable();
                $table->text('deskripsi')->nullable();
                $table->string('link_url', 500)->nullable();
                $table->integer('urutan')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman_agendas');
    }
};
