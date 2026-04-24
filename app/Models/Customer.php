<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{

    protected $fillable = ['nama_pembeli', 'telepon', 'alamat'];
public function transactions()
{
    return $this->hasMany(Transaction::class);
}}
