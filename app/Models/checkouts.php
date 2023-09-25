<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class checkouts extends Model
{
    use HasFactory;
    protected $table = "checkouts";
    protected $fillable = ['created_at', 'updated_at', 'item_discount', 'parent_checkout_id', 'parent_checkout_uuid', 'id', 'uuid', 'gross_sales', 'item_name', 'refunded_quantity', 'item_id', 'sales_type_name', 'tax_amount', 'item_variant_name', 'is_deleted', 'track_stock', 'payment_id', 'payment_uuid', 'is_program_item', 'sales_type_id', 'item_variant_id', 'item_price_library', 'category_name', 'position', 'net_sales', 'cogs', 'sku', 'is_recipe', 'redeem_amount', 'quantity', 'price', 'item_price_discount', 'item_price_discount_gratuity', 'custom_amount', 'business_id', 'item_price', 'total_price', 'outlet_id', 'item_image', 'category_id', 'item_price_quantity', 'discount_amount', 'gratuity_amount', 'note', 'gratuities', 'discounts', 'modifiers', 'bundle_id', 'item_type', 'since', 'until'];
}
