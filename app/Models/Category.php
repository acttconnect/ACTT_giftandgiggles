<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Yahan vendor_id add karein
    protected $fillable = ['name', 'parent_id', 'user_id', 'vendor_id'  ,  'image',];

    // Subcategories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Parent category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Vendor relationship (Optional but recommended)
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    
    // User relationship (For Admin created categories)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products() {
        return $this->hasMany(Product::class);
    }
    
}