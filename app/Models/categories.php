<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class categories extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = "category";
    protected $fillable = [
        'id',
        'created_at',
        'updated_at',
        'synchronized_at',
        'is_deleted',
        'name',
        'description',
        'business_id',
        'outlet_id',
        'guid',
        'uniq_id',
        'has_business_level_entity',
        'gofood_sort_index'
    ];
}
