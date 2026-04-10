<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class CategoryModel extends Model
{
    use HasFactory;
    protected $table='categories';
    protected $fillable=['name','description'];

    public function products(){
        return $this->hasMany(ProductModel::class);
    }
    public function orders(){
        return $this->hasMany(OrderModel::class);
    }
}
