<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->decimal('price_max', 12, 2)->nullable()->after('price_start');
            $table->text('price_note')->nullable()->after('price_type');
            $table->unsignedSmallInteger('warranty_days')->nullable()->after('price_note');
            $table->boolean('supports_emergency')->default(false)->after('warranty_days');
            $table->unsignedSmallInteger('emergency_response_minutes')->nullable()->after('supports_emergency');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn([
                'price_max',
                'price_note',
                'warranty_days',
                'supports_emergency',
                'emergency_response_minutes',
            ]);
        });
    }
};
