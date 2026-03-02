<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFyi extends Model
{
    protected $table = 'customer_fyi';
    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'domisili',
        'tahun_lahir'
    ];
}
