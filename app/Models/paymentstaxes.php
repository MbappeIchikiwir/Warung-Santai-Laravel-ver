<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paymentstaxes extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = "payment_taxes";
    protected $fillable = [
        'created_at',
        'updated_at',
        'amount',
        'tax_id',
        'payment_id',
        'payment_uuid',
        'id',
        'uuid',
        'taxable_amount',
        'total',
        'name',
        'since',
        'until'
    ];
}
