<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('editorial_calendar_settings', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('year')->default(2027);
            $table->unsignedTinyInteger('people_count')->default(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('editorial_calendar_settings');
    }
};
