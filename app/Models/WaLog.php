<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class WaLog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'wa_logs';

    protected $fillable = [
        'paket_id',
        'customer_id',
        'tipe',
        'pesan',
        'status',
        'message_id',
        'respons',
        'waktu_kirim',
        'waktu_baca',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
        'waktu_baca' => 'datetime',
    ];

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
