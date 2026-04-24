<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory; 
    protected $fillable = ['title', 'content', 'is_public', 'category_id'];
    protected $casts = ['is_public' => 'boolean'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function users() {
        return $this->belongsToMany(User::class)
                    ->withPivot('role')
                    ->withTimestamps();
    }
}
