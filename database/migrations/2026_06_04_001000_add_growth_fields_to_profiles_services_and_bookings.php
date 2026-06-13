<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('provider_profiles', function (Blueprint $table): void {
            $table->json('service_areas')->nullable()->after('city');
            $table->string('operating_hours')->nullable()->after('phone');
            $table->text('portfolio_note')->nullable()->after('description');
        });

        Schema::table('services', function (Blueprint $table): void {
            $table->unsignedBigInteger('view_count')->default(0)->after('status');
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->dateTime('reschedule_requested_date')->nullable()->after('booking_date');
            $table->foreignId('reschedule_requested_by')->nullable()->after('reschedule_requested_date')->constrained('users')->nullOnDelete();
            $table->text('reschedule_note')->nullable()->after('reschedule_requested_by');
            $table->string('reschedule_status')->nullable()->after('reschedule_note');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('reschedule_requested_by');
            $table->dropColumn(['reschedule_requested_date', 'reschedule_note', 'reschedule_status']);
        });

        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn('view_count');
        });

        Schema::table('provider_profiles', function (Blueprint $table): void {
            $table->dropColumn(['service_areas', 'operating_hours', 'portfolio_note']);
        });
    }
};
