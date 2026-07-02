<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'category', 'brand', 'price', 'stock', 
        'sold', 'ram', 'storage', 'condition', 'images', 'description'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'sold' => 'integer',
        'images' => 'array', // Cast JSON to array automatically
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    // Get first image or placeholder
    public function getPrimaryImageAttribute()
    {
        if ($this->images && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }
        return 'https://via.placeholder.com/400x400?text=No+Image';
    }

    // Get all image URLs
    public function getImageUrlsAttribute()
    {
        if (!$this->images) return [];
        
        return array_map(function($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }
}