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
        Schema::create('contact_tag', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('contact_id')->constrained()->onDelete('cascade');//contactsテーブルのid
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');//tags
            $table->unique(['contact_id', 'tag_id']);//contact_idとtag_idの組み合わせを一意にする
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_tag');
    }
};
