<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id','name','price','old_price','stock',
        'brand','color','image_url','short_description','description',
        'status', // active|draft
    ];

    protected $casts = [
        'price'     => 'integer',
        'old_price' => 'integer',
        'stock'     => 'integer',
    ];

    /** Relations */
    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }
public function category()
{
    return $this->belongsTo(\App\Models\Category::class);
}

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Scopes */
    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeSearch($q, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') return $q;

        return $q->where(function ($x) use ($term) {
            $x->where('name', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /** Accessors */
    public function getDisplayPriceAttribute(): string
    {
        return '৳' . number_format((int) $this->price, 0);
    }

    /**
     * Browser-usable image URL for the product.
     * Handles:
     * - Absolute URLs (http/https) => returned as-is
     * - Stored files (e.g. "products/foo.jpg") => "/storage/products/foo.jpg"
     * - Already prefixed "storage/..." or accidental "public/..." => normalized
     * - Backslashes from Windows => normalized
     * - Empty => placeholder
     */
    public function getImageSrcAttribute(): string
    {
        $img = (string) ($this->image_url ?? '');

        if ($img === '') {
            return asset('images/placeholders/product.png');
        }

        // External link? use as-is
        if (Str::startsWith($img, ['http://', 'https://', '//'])) {
            return $img;
        }

        // Normalize slashes and trim
        $img = ltrim(str_replace('\\', '/', $img), '/');

        // If someone stored "public/products/xyz.jpg", strip "public/"
        if (Str::startsWith($img, 'public/')) {
            $img = substr($img, 7);
        }

        // If already "storage/..." just return asset($img)
        if (Str::startsWith($img, 'storage/')) {
            return asset($img);
        }

        // Normal uploaded file saved via ->store('products','public') => "products/xyz.jpg"
        return asset('storage/' . $img);
    }
}
