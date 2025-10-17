<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class CustomerAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'customer_admin';

    protected $fillable = [
        'customer_id',
        'global_id',
        'nama',
        'email',
        'password',
        'remember_token',
        'reset_token',
        'reset_token_created_at',
        'email_verified_at',
        'email_verification_token',
        'email_verification_token_created_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'reset_token_created_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'email_verification_token_created_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    public function markEmailAsVerified()
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
            'email_verification_token' => null,
            'email_verification_token_created_at' => null,
        ])->save();
    }
}