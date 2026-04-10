<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    use HasFactory;
    protected $table='orders';
    protected $fillable=['product_id','quantity','total_price'];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function products(){
        return $this->hasMany(ProductModel::class);
    }
    public function category(){
        return $this->belongsTo(CategoryModel::class);
    }
}
