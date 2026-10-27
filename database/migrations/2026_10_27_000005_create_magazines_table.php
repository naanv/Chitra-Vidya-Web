<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magazines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('publisher', 30)->default('jurnalistik');
            $table->string('title', 150);
            $table->string('slug', 190)->unique();
            $table->string('edition', 80)->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image', 255)->nullable();
            $table->string('credit', 200)->nullable();
            $table->string('pdf_path', 255)->nullable();
            $table->unsignedBigInteger('pdf_size')->nullable();
            $table->integer('page_count')->nullable();
            $table->string('conversion_status', 30)->default('queued');
            $table->boolean('allow_download')->default(true);
            $table->string('status', 30)->default('draft');
            $table->text('correction_note')->nullable();
            $table->timestamp('originality_confirmed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['publisher', 'status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magazines');
    }
};
