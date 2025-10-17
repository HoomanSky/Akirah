<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerMember extends Model
{
    use HasFactory;

    protected $table = 'customer_member';

    protected $fillable = [
        'customer_id',
        'global_id',
        'kode_anggota',
        'nama_anggota',
        'email',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
