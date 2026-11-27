<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
class Slider extends Model
{
    protected $fillable = [
        'store_id',
        'name',
        'title',
        'image_path',
        'link',
        'order',
        'is_active',
    ];
    protected $casts = [
        'order' => 'integer',
        'is_active' => 'boolean',
    ];
        public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }
    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function updatedby()
    {
        return $this->belongsTo(User::class, 'updated_id');
    }

    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return asset('front/assets/img/no-image-found.webp');
        }

        // Check in the symlinked 'stores' folder inside public
        if (file_exists(public_path('storage/sliders/' . $this->image))) {
            return asset('storage/sliders/' . $this->image);
        }

        // Fallback to other locations (optional)
        if (Storage::disk('public')->exists('storage/sliders/' . $this->image)) {
            return Storage::disk('public')->url('storage/sliders/' . $this->image);
        }

        return asset('front/assets/img/no-image-found.webp');
    }
}
