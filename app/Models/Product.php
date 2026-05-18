<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductImage;
use App\Models\ProductVariant;

class Product extends Model
{
protected $fillable = [
    'name', 
    'category_id',
    'sub_cat_id', 
    'price',
    'actual_price',
    'discount',
    'stock', 
    'status', 
    'shipping_days', 
    'delivery_days', 
    'description', 
    'image',
    'vendor_id',
    'gst_percentage',   
    'size',             
    'color'             
];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }


//    public function subCategory()
//             {
//                 return $this->belongsTo(Category::class, 'sub_category_id');
//             }
            public function subCategory()
{
    return $this->belongsTo(Category::class, 'sub_cat_id');
}

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    } 

    public function user()
        {
        
            return $this->belongsTo(User::class, 'user_id');
        }
    
        public function reviews()
    {
        return $this->hasMany(Review::class);
    }
 // App\Models\Product.php
public function averageRating()
{

    return $this->reviews()->count() > 0 ? round($this->reviews()->avg('rating'), 1) : 0;
}

public function productvariants()
{
    return $this->hasMany(ProductVariant::class, 'product_id', 'id');
}

public function productImages()
{
    return $this->hasMany(ProductImage::class, 'product_id', 'id');
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

// public function variants()
// {
//     return $this->hasMany(ProductVariant::class);
// }


// public function images()
// {
//     return $this->hasMany(ProductImage::class);
// }

 
}
