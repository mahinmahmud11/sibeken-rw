<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained('rws');
            $table->foreignId('warga_id')->constrained('warga');
            
            $table->string('tipe'); // pengaduan, aspirasi, informasi
            $table->string('kategori');
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('lokasi')->nullable();
            
            $table->string('status')->default('baru'); // baru, ditindaklanjuti, selesai, ditolak
            $table->timestamp('selesai_at')->nullable();
            $table->foreignId('ditangani_oleh')->nullable()->constrained('users');
            
            $table->json('lampiran')->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('views_count')->default(0);
            $table->boolean('is_anonim')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pengaduan_tanggapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduan')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('parent_id')->nullable()->constrained('pengaduan_tanggapan')->onDelete('cascade');
            
            $table->text('isi');
            $table->boolean('is_official')->default(false);
            $table->string('ubah_status')->nullable();
            $table->json('lampiran')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan_tanggapan');
        Schema::dropIfExists('pengaduan');
    }
};
