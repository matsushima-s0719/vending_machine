<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    // 保存を許可する項目
    protected $fillable = [
        'company_name',
        'street_address',
        'representative_name',
    ];
}
