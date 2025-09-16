<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','slug','image_url',
    ];

    /** Relations */
    // public function products()
    // {
    //     return $this->hasMany(Product::class);
    // }
    public function products()
    {
    return $this->hasMany(\App\Models\Product::class);
    }

    /** Scopes */
    public function scopeNamed($query, string $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }
}
