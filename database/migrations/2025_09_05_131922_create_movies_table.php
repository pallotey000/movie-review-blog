<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('genre')->nullable();
            $table->year('release_year')->nullable();
            $table->string('director')->nullable();
            $table->integer('duration')->nullable(); // minutes
            $table->decimal('rating', 3, 1)->nullable(); // average rating
            $table->string('poster')->nullable(); // storage path
            $table->timestamps();
        });
    }

    public function down() { Schema::dropIfExists('movies'); }
};
