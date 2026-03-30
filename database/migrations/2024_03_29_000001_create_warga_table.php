<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained('rws');
            $table->foreignId('rt_id')->constrained('rts');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('nik', 16)->unique();
            $table->string('no_kk', 16);
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->string('golongan_darah', 3)->nullable();
            $table->string('status_perkawinan');
            $table->string('pekerjaan')->nullable();
            $table->string('pendidikan')->nullable();
            
            $table->boolean('is_kepala_keluarga')->default(false);
            $table->string('status_dalam_keluarga')->nullable();
            $table->text('alamat')->nullable();
            $table->string('status_domisili')->nullable();
            
            $table->boolean('bpjs_kesehatan')->default(false);
            $table->string('no_bpjs_kesehatan')->nullable();
            $table->boolean('bpjs_ketenagakerjaan')->default(false);
            $table->boolean('is_dtks')->default(false);
            
            $table->string('status_verifikasi')->default('belum'); // belum, terverifikasi, ditolak
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->text('catatan_verifikasi')->nullable();
            
            $table->string('ktp_path')->nullable();
            $table->string('kk_path')->nullable();
            $table->string('foto_path')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warga');
    }
};
