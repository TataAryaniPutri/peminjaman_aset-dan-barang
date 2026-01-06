<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    // Tambahkan baris ini untuk mengizinkan kolom diisi secara massal
    protected $fillable = [
        'user', 
        'action', 
        'description'
    ];
}