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
            $table->text('content');
            $table->string('driver')->nullable();
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->string('tracking_code')->nullable();
            $table->json('response')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messto_messages');
    }
};
