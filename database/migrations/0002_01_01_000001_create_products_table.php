<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 15, 2);
            $table->decimal('original_price', 15, 2)->nullable();
            $table->enum('grade', ['A', 'B', 'C'])->default('B');
            $table->string('brand')->nullable();
            $table->enum('condition_detail', ['like_new', 'good', 'fair'])->default('good');
            $table->enum('status', ['draft', 'pending', 'active', 'sold', 'archived'])->default('pending');
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_boosted')->default(false);
            $table->timestamp('boost_until')->nullable();
            $table->integer('views')->default(0);
            $table->string('location')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->text('defects')->nullable();
            $table->text('history')->nullable();
            $table->timestamps();

            $table->index(['status', 'grade']);
            $table->index('is_boosted');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
