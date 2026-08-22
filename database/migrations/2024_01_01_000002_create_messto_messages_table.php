<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messto_messages', function (Blueprint $table) {
            $table->id();
            $table->string('recipient');
            $table->text('content')->nullable();
            $table->string('pattern_id')->nullable();
            $table->string('driver')->nullable();
            $table->string('provider_used')->nullable();
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->string('tracking_code')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->unsignedInteger('retry_count')->default(0);
            $table->json('response')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messto_messages');
    }
};
