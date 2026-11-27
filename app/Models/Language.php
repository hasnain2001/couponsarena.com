<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Language extends Model
{
    use HasFactory;

    protected $table = 'languages';

    protected $fillable = [
        'flag',
        'name',
        'code',
        'status',
        'user_id',
        'updated_id',
    ];

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class, 'language_id', 'id');
    }

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'language_id', 'id');
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class, 'language_id', 'id');
    }

    /**
     * Public URL for the flag, or a placeholder.
     *
     * Handles legacy DB values like "uploads/lang/abc.png" by keeping
     * only the basename and re-pointing at the current "flag/" folder.
     */
    public function getFlagUrlAttribute(): string
    {
        if (empty($this->flag)) {
            return asset('front/assets/img/no-image-found.webp');
        }

        $filename = basename($this->flag);

        if (Storage::disk('public')->exists('flag/' . $filename)) {
            return Storage::disk('public')->url('flag/' . $filename);
        }

        return asset('front/assets/img/no-image-found.webp');
    }
}