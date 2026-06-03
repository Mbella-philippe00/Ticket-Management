<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('reference')->unique(); // TKT-YYYY-NNNNN
            $table->string('title');
            $table->text('description');
            $table->string('status')->default('open'); // TicketStatus enum
            $table->string('priority')->default('medium'); // TicketPriority enum
            $table->string('type')->default('incident'); // TicketType enum
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sla_policy_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('first_response_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->unsignedTinyInteger('satisfaction_score')->nullable(); // 1-5
            $table->ulid('parent_ticket_id')->nullable();
            $table->string('source')->default('web'); // TicketSource enum
            $table->timestamps();
            $table->softDeletes();

            // Indexes for common queries
            $table->index('status');
            $table->index('priority');
            $table->index('type');
            $table->index('due_at');
            $table->index(['status', 'priority']);
            $table->index(['assignee_id', 'status']);
            $table->index(['requester_id', 'status']);
        });

        // Self-referencing foreign key for parent tickets
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreign('parent_ticket_id')->references('id')->on('tickets')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
