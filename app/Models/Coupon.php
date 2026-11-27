<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Coupon extends Model
{
  use HasFactory;

    protected $table = 'coupons';

    protected $fillable = [
        'language_id',
        'store_id',
        'name',
        'clicks',
        'order',
        'description',
        'code',
        'sort',
        'destination_url',
        'top_coupons',
        'ending_date',
        'status',
        'authentication',
    ];
    protected $casts = [
        'ending_date' => 'datetime',
    ];

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }
    public function stores()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
     public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
