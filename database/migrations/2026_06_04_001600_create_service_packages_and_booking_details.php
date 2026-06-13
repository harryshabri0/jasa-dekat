<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('price_type')->default('fixed');
            $table->boolean('is_inspection')->default(false)->index();
            $table->json('keywords')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->foreignId('service_package_id')->nullable()->after('service_id')->constrained('service_packages')->nullOnDelete();
            $table->text('problem_description')->nullable()->after('note');
            $table->string('item_type')->nullable()->after('problem_description');
            $table->string('item_detail')->nullable()->after('item_type');
            $table->unsignedSmallInteger('quantity')->default(1)->after('item_detail');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('service_package_id');
            $table->dropColumn(['problem_description', 'item_type', 'item_detail', 'quantity']);
        });

        Schema::dropIfExists('service_packages');
    }
};
