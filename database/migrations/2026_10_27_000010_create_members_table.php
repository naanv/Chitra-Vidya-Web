<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->nullable()->constrained('academic_periods')->restrictOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('member_units')->restrictOnDelete();
            $table->string('group', 30); // guru, osis, jurnalistik, founder
            $table->string('nickname', 80);
            $table->string('full_name', 160);
            $table->string('photo', 255)->nullable();
            $table->string('subject_or_position', 160)->nullable();
            $table->string('role_title', 120)->nullable();
            $table->string('founder_batch', 40)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['group', 'period_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
