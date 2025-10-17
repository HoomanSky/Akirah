<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerInvoice extends Model
{
    use HasFactory;

    protected $table = 'customer_invoice';

    protected $fillable = [
        'customer_id',
        'invoice_number',
        'invoice_date',
        'period_start',
        'period_end',
        'core_price',
        'member_price',
        'total_price',
        'payment_status',
        'payment_description',
        'payment_date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
