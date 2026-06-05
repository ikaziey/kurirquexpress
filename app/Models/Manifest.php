<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Manifest extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nomor_manifest',
        'kurir_nama',
        'tanggal',
        'total_paket',
        'status',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pakets()
    {
        return $this->hasMany(Paket::class, 'manifest_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
