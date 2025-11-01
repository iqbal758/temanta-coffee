<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan'; // penting supaya Laravel tau tabelnya Penjualan
    protected $fillable = ['name', 'email', 'menu', 'quantity', 'photo', 'note', 'price', 'payment', 'payment_type'];
}
