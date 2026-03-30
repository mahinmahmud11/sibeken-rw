<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bansos_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained('rws');
            $table->foreignId('dibuat_oleh')->constrained('users');
            
            $table->string('nama');
            $table->string('tipe'); // sembako, tunai, lainnya
            $table->text('deskripsi')->nullable();
            $table->string('sumber_dana')->nullable();
            
            $table->string('status')->default('disiapkan'); // disiapkan, aktif, disalurkan, selesai
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            
            $table->unsignedInteger('target_penerima')->nullable();
            $table->decimal('nilai_per_penerima', 15, 2)->nullable();
            $table->json('dokumen')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('bansos_penerima', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bansos_program_id')->constrained('bansos_program')->onDelete('cascade');
            $table->foreignId('warga_id')->constrained('warga')->onDelete('cascade');
            
            $table->boolean('is_disalurkan')->default(false);
            $table->timestamp('disalurkan_at')->nullable();
            $table->foreignId('disalurkan_oleh')->nullable()->constrained('users');
            $table->text('catatan')->nullable();
            
            $table->timestamps();
            
            $table->unique(['bansos_program_id', 'warga_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bansos_penerima');
        Schema::dropIfExists('bansos_program');
    }
};
