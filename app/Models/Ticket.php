<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'location', 'image_path', 'status'];

    // Relasi ke User yang membuat laporan [cite: 40]
    public function user() { return $this->belongsTo(User::class); }
    
    // Relasi ke Kategori/Divisi [cite: 15, 38]
    public function category() { return $this->belongsTo(Category::class); }
    
    // Relasi ke Komentar (Satu tiket punya banyak komentar)
    public function comments() { return $this->hasMany(Comment::class); }
}