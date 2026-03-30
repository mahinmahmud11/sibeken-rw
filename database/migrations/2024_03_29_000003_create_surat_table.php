<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained('rws');
            $table->foreignId('rt_id')->constrained('rts');
            $table->foreignId('warga_id')->constrained('warga');
            $table->foreignId('dibuat_oleh')->constrained('users');
            
            $table->string('nomor_surat')->nullable()->unique();
            $table->string('jenis_surat');
            $table->string('perihal');
            $table->text('keperluan');
            $table->json('data_tambahan')->nullable();
            $table->text('catatan_pemohon')->nullable();
            
            $table->string('status')->default('menunggu'); // menunggu, diproses, disetujui, selesai, ditolak
            $table->text('catatan_penolakan')->nullable();
            
            $table->foreignId('disetujui_ketua_rt')->nullable()->constrained('users');
            $table->timestamp('disetujui_rt_at')->nullable();
            
            $table->foreignId('disetujui_ketua_rw')->nullable()->constrained('users');
            $table->timestamp('disetujui_rw_at')->nullable();
            
            $table->string('ttd_ketua_rt_path')->nullable();
            $table->string('ttd_ketua_rw_path')->nullable();
            $table->timestamp('ttd_at')->nullable();
            
            $table->string('pdf_path')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
