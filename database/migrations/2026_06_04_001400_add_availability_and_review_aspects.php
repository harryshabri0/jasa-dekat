<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('provider_profiles', function (Blueprint $table): void {
            $table->json('availability_schedule')->nullable()->after('operating_hours');
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->unsignedTinyInteger('punctuality_rating')->nullable()->after('rating');
            $table->unsignedTinyInteger('quality_rating')->nullable()->after('punctuality_rating');
            $table->unsignedTinyInteger('communication_rating')->nullable()->after('quality_rating');
            $table->unsignedTinyInteger('value_rating')->nullable()->after('communication_rating');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropColumn([
                'punctuality_rating',
                'quality_rating',
                'communication_rating',
                'value_rating',
            ]);
        });

        Schema::table('provider_profiles', function (Blueprint $table): void {
            $table->dropColumn('availability_schedule');
        });
    }
};
