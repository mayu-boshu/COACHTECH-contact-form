<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');//カテゴリID
            $table->string('first_name', 255);//名前（姓）
            $table->string('last_name', 255);//名前（名）
            $table->tinyInteger('gender')->unsigned()->comment('性別 : 1 : 男性 2 : 女性');
            $table->string('email', 255);//メールアドレス
            $table->string('tel', 11);//電話番号
            $table->string('address', 255);//住所
            $table->string('building', 255)->nullable();//建物名
            $table->text('detail');//詳細
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
