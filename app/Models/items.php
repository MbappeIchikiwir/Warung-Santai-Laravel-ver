<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class items extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = "items";
    protected $fillable = [
        'id',
        'name',
        'image',
        'business_id',
        'category_id',
        'created_at',
        'updated_at',
        'outlet_id',
        'guid',
        'synchronized_at',
        'item_variants',
        'category',
        'is_sales_type_price',
        'condition',
        'is_deleted',
        'is_recipe',
        'alert',
        'background_color',
        'description',
        'uniq_id',
        'active_modifiers'
    ];
}
