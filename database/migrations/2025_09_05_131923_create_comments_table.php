<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name')->nullable(); // if guest allowed
            $table->text('body');
            $table->unsignedTinyInteger('rating')->nullable(); // 1-10
            $table->timestamps();
        });
    }

    public function down() { Schema::dropIfExists('comments'); }
};
