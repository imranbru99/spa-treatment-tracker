<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0726_diary', function (Blueprint $table) {
            $table->id();
            $table->string('attachment_ref');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->boolean('public_flag')->default(false);
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->string('severity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0726_diary');
    }
};
