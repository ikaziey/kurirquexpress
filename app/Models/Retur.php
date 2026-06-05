<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Retur extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'paket_id',
        'alasan',
        'label_dicetak',
        'tgl_retur',
        'no_resi_retur',
        'status',
    ];

    protected $casts = [
        'label_dicetak' => 'boolean',
        'tgl_retur' => 'datetime',
    ];

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }
}
