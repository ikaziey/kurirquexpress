<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Paket extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'no_resi',
        'ekspedisi',
        'nilai_cod',
        'status',
        'customer_id',
        'manifest_id',
        'wa_status',
        'tgl_diterima',
        'scan_metode',
        'ongkir_lokal',
    ];

    protected $casts = [
        'tgl_diterima' => 'datetime',
        'nilai_cod' => 'decimal:0',
        'ongkir_lokal' => 'decimal:0',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function manifest()
    {
        return $this->belongsTo(Manifest::class, 'manifest_id');
    }

    public function retur()
    {
        return $this->hasOne(Retur::class, 'paket_id');
    }

    public function waLogs()
    {
        return $this->hasMany(WaLog::class, 'paket_id');
    }
}
