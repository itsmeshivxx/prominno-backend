<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Brand;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'product_name',
        'product_description',
    ];

    /**
     * Product belongs to a Seller (User)
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Product has multiple brands
     */
    public function brands()
    {
        return $this->hasMany(Brand::class, 'product_id');
    }
}
