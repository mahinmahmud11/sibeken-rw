<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained('rws');
            $table->foreignId('dibuat_oleh')->constrained('users');
            
            $table->string('judul');
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->timestamp('tanggal_mulai');
            $table->timestamp('tanggal_selesai')->nullable();
            
            $table->foreignId('target_rt_id')->nullable()->constrained('rts');
            $table->string('status')->default('draft'); // draft, published, selesai, dibatalkan
            $table->boolean('is_wajib_hadir')->default(false);
            $table->string('cover_path')->nullable();
            $table->unsignedInteger('peserta_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('agenda_peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained('agendas')->onDelete('cascade');
            $table->foreignId('warga_id')->constrained('warga')->onDelete('cascade');
            
            $table->string('status'); // hadir, tidak_hadir, izin
            $table->timestamp('hadir_at')->nullable();
            $table->text('catatan')->nullable();
            
            $table->timestamps();
            
            $table->unique(['agenda_id', 'warga_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_peserta');
        Schema::dropIfExists('agendas');
    }
};
