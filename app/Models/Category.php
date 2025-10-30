<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'category';

    protected $fillable = ['categories', 'slug'];

    // Relasi: satu kategori punya banyak blog
    public function blogs()
    {
        return $this->hasMany(BlogModel::class, 'category_id');
    }
}
