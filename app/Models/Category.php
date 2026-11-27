<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
class Category extends Model
{
 use HasFactory;
    protected $table = 'categories';
    protected $fillable = [
        'name',
        'slug',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'status',
        'authentication',
        'image',
    ];

        // Category Model
    public function stores()
    {
        return $this->hasMany(Store::class); 
    }
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id'); 
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
        public function getUpdatedAtKarachiAttribute()
    {
        return $this->updated_at->setTimezone('Asia/Karachi');
    }
       public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return asset('front/assets/img/no-image-found.webp');
        }

        // Check in the symlinked 'stores' folder inside public
        if (file_exists(public_path('storage/categories/' . $this->image))) {
            return asset('storage/categories/' . $this->image);
        }

        // Fallback to other locations (optional)
        if (Storage::disk('public')->exists('storage/categories/' . $this->image)) {
            return Storage::disk('public')->url('storage/categories/' . $this->image);
        }

        return asset('front/assets/img/no-image-found.webp');
    }
}
