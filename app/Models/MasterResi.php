<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterResi extends Model
{
    protected $table = 'master_resi';

    protected $fillable = [
        'no_resi',
        'nama',
        'no_wa',
        'alamat',
        'kecamatan',
        'ekspedisi',
        'nilai_cod'
    ];
}