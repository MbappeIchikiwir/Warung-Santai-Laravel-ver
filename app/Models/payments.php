<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payments extends Model
{
    use HasFactory;
    protected $table = "payments";
    protected $fillable = ['id', 'payment_no', 'created_at', 'updated_at', 'parent_payment_created_at', 'total_collected', 'total_item_price_amount', 'name', 'parent_payment_id', 'payment_type', 'payment_type_label', 'customer_id', 'payment_note', 'discounts', 'subtotal', 'gratuities', 'taxes', 'tendered', 'change', 'include_gratuity_tax', 'enable_tax', 'enable_gratuity', 'card_type', 'card_no', 'transaction_date', 'transaction_time', 'collected_by', 'served_by', 'synchronized_at', 'outlet_id', 'pg_mid', 'mpos_device_id', 'transaction_certificate', 'transaction_status_info', 'mpos_transaction_date', 'merchant_id', 'transaction_reference', 'transaction_number', 'order_info', 'cc_name', 'pii', 'guid', 'uniq_id', 'invoice_due_date', 'invoice_no', 'invoice_deposit_amount', 'invoice_payment_records', 'payment_discounts', 'payment_taxes', 'payments_gratuities', 'checkouts', 'payment_refunds', 'is_refund_breakdown', 'total_refund', 'is_refunded', 'refund_amount', 'customer_name', 'customer_phone', 'customer_email', 'table_name', 'total_rounding_amount', 'order_id', 'since', 'until'];
}
