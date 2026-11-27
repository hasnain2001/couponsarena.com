<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
            'name',
            'email',
            'password',
            'role',
        ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
        public function getAvatarUrlAttribute()
    {
        if (empty($this->avatar)) {
            return asset('front/assets/img/no-image-found.webp');
        }

        // Using Laravel's public disk (storage/app/public/avatars/)
        if (Storage::disk('public')->exists('storage/avatars/' . $this->avatar)) {
            return Storage::disk('public')->url('storage/avatars/' . $this->avatar);
        }

        // Fallback: maybe you stored directly in public/avatars/ (without symlink)
        if (file_exists(public_path('storage/avatars/' . $this->avatar))) {
            return asset('storage/avatars/' . $this->avatar);
        }

        return asset('front/assets/img/no-image-found.webp');
    }
     protected static function booted()
    {
        static::deleting(function ($user) {
            $folder = "avatars/{$user->id}";
            if (Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->deleteDirectory($folder);
            }
        });
    }
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
        public function coupons()
    {
        return $this->hasMany(Coupon::class, 'user_id');
    }
        public function Stores()
    {
        return $this->hasMany(Store::class, 'user_id');
    }
       public function Blogs()
    {
        return $this->hasMany(Blog::class, 'user_id');
    }
       public function Category()
    {
        return $this->hasMany(Category::class, 'user_id');
    }
      public function Language()
    {
        return $this->hasMany(Language::class, 'user_id');
    }
    
}
