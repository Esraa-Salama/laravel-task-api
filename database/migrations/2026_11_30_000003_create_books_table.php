<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table): void {
            $table->id();
            $table->string('title')->index();
            $table->string('author');
            $table->decimal('price', 10, 2)->unsigned();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->index(['category_id', 'title']);
        });
    }

    public function down(): void { Schema::dropIfExists('books'); }
};
