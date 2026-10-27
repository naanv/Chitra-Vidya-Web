<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('publisher', 30)->default('jurnalistik');
            $table->string('title', 150);
            $table->string('slug', 190)->unique();
            $table->text('excerpt')->nullable();
            $table->mediumText('body')->nullable();
            $table->string('featured_image', 255)->nullable();
            $table->string('featured_alt', 200)->nullable();
            $table->string('featured_credit', 200)->nullable();
            $table->text('sources')->nullable();
            $table->text('correction_note')->nullable();
            $table->string('status', 30)->default('draft');
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('originality_confirmed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->integer('view_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['category_id']);
            $table->index(['publisher', 'status', 'published_at']);
        });

        // Add FULLTEXT index on MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE articles ADD FULLTEXT fulltext_title_excerpt (title, excerpt)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
