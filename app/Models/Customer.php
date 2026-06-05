<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Customer extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'nama',
        'no_wa',
        'alamat',
        'kecamatan',
        'total_paket',
    ];

    public function pakets()
    {
        return $this->hasMany(Paket::class, 'customer_id');
    }

    public function waLogs()
    {
        return $this->hasMany(WaLog::class, 'customer_id');
    }
}
