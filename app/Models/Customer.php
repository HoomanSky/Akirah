<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customer';

    protected $fillable = [
    'nama_lembaga',
    'nomor_izin',
    'provinsi',
    'kota',
    'kecamatan',
    'kelurahan',
    'alamat',
    'alamat_koordinat',
    'email',
    'password',
    'nama_pic',
    'nomor_kontak_pic',
    'email_pic',
    'customer_db',
    'customer_code',
    'core_price',
    'member_price',
    'admin_max',
    'member_max',
    'status_customer',
    'registered_at',
    'expired_at',
    'disabled_at',
];

    public function admins()
    {
        return $this->hasMany(CustomerAdmin::class, 'customer_id');
    }

    public function invoices()
    {
        return $this->hasMany(CustomerInvoice::class, 'customer_id');
    }

    public function members()
    {
        return $this->hasMany(CustomerMember::class, 'customer_id');
    }
}
