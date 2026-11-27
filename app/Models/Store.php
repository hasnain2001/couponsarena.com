<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
class Store extends Model
{
    use HasFactory;
    // use SoftDeletes;
    protected $fillable = [
        'language_id',
        'network_id',
        'category_id',
        'name',
        'slug',
        'top_store',
        'description',
        'link',
        'top_store',
        'title',
        'meta_tag',
        'meta_keyword',
        'meta_description',
        'status',
        'authentication',
        'image',
        'content',
        'about',
    ];

    public function categories()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
     public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }
    public function coupons()
    {
        return $this->hasMany(Coupon::class, 'store_id');
    }
    public function networks()
    {
        return $this->belongsTo(Network::class, 'network_id');
    }
    public function network()
    {
        return $this->belongsTo(Network::class, 'network_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
        public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return asset('front/assets/img/no-image-found.webp');
        }

        // Check in the symlinked 'stores' folder inside public
        if (file_exists(public_path('storage/stores/' . $this->image))) {
            return asset('storage/stores/' . $this->image);
        }

        // Fallback to other locations (optional)
        if (Storage::disk('public')->exists('storage/stores/' . $this->image)) {
            return Storage::disk('public')->url('storage/stores/' . $this->image);
        }

        return asset('front/assets/img/no-image-found.webp');
    }
    protected static function booted()
    {
        static::deleting(function ($store) {
            $folder = "stores/{$store->id}";
            if (Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->deleteDirectory($folder);
            }
        });
    }
}
