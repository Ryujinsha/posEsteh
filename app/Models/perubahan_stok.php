<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class perubahan_stok extends Model
{
    protected $table = 'perubahan_stoks';
    protected $fillable = ['produk_id', 'jumlah_perubahan', 'keterangan'];
    
}
