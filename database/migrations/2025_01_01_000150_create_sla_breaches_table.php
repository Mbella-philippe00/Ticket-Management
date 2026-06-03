<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_breaches', function (Blueprint $table) {
            $table->id();
            $table->ulid('ticket_id');
            $table->foreignId('policy_id')->constrained('sla_policies')->cascadeOnDelete();
            $table->string('breach_type'); // response|resolution
            $table->timestamp('breached_at');
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();

            $table->foreign('ticket_id')->references('id')->on('tickets')->cascadeOnDelete();
            $table->index(['ticket_id', 'breach_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_breaches');
    }
};
