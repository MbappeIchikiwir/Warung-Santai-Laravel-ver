<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cheoutdisc extends Model
{
    use HasFactory;
    protected $table = "cheoutdisc";
    public $timestamps = false;
    protected $fillable = [
        'discount_id', 'discount_type', 'discount_name', 'discount_percentage', 'discount_cash', 'discount_amount', 'payment_id', 'payment_uuid', 'checkouts_uuid', 'since', 'until'
    ];
}
