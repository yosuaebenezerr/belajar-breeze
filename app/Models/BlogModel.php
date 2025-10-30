<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BlogModel extends Model
{
    use HasFactory;
    protected $table = 'data_uploads';
    protected $fillable = ['slug', 'title', 'author', 'bodycontent'];

    protected $guarded = ['id'];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function slug()
    {
        return $this->hasMany(BlogModel::class, 'slug');
    }
}
