<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    // 規約2に従い、DB操作をModelに記載
    // functionの開きカッコ { は改行せず、前にスペースを記述
    public function getAllProducts() {
        return $this->all();
    }
}