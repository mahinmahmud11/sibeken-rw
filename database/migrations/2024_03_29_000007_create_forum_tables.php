<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_topik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rw_id')->constrained('rws');
            $table->foreignId('user_id')->constrained('users');
            
            $table->string('tipe'); // diskusi, pengumuman
            $table->string('kategori');
            $table->string('judul');
            $table->text('isi');
            
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->boolean('is_anonim')->default(false);
            
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('komentar_count')->default(0);
            
            $table->timestamp('last_activity_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('forum_komentar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forum_topik_id')->constrained('forum_topik')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('parent_id')->nullable()->constrained('forum_komentar')->onDelete('cascade');
            
            $table->text('isi');
            $table->unsignedInteger('likes_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_komentar');
        Schema::dropIfExists('forum_topik');
    }
};
