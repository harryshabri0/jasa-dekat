<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_knowledge_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('topic')->index();
            $table->string('audience')->default('all')->index();
            $table->json('keywords')->nullable();
            $table->text('content');
            $table->unsignedTinyInteger('priority')->default(5)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_knowledge_documents');
    }
};

