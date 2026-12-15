<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class item_transaksi extends Model
{
    protected $table = 'item_transaksis';
    protected $fillable = ['transaksi_id', 'produk_id', 'jumlah', 'harga'];
}
