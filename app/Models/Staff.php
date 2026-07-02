<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'name', 'email', 'phone', 'role', 'status', 'sales_count'
    ];

    protected $casts = [
        'sales_count' => 'integer',
    ];
}