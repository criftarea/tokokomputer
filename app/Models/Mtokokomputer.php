<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mtokokomputer extends Model
{
    use HasFactory;
    protected $table = 'tokokomputer';
    protected $fillable = ['id', 'kode', 'merek', 'tipe', 'spesifikasi','harga', 'stok'];
}