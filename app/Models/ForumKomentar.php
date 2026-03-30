<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumKomentar extends Model
{
    use SoftDeletes;

    protected $table = 'forum_komentar';

    protected $fillable = [
        'forum_topik_id', 'user_id', 'parent_id',
        'isi', 'likes_count',
    ];

    public function topik()  { return $this->belongsTo(ForumTopik::class, 'forum_topik_id'); }
    public function user()   { return $this->belongsTo(User::class); }
    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function replies() { return $this->hasMany(self::class, 'parent_id'); }
}
