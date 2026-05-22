<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            // 👇 Seederが入れようとしている3つの箱を用意します！
            $table->string('company_name'); // メーカー名
            $table->string('street_address')->nullable(); // 住所
            $table->string('representative_name')->nullable(); // 代表者名
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('companies');
    }
};