<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->string('hotel_name')->nullable();
            $table->text('hotel_description')->nullable();
            $table->string('hotel_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'hotel_name',
                'hotel_description',
                'hotel_image',
            ]);
        });
    }
};