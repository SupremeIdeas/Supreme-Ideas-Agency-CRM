<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cohurt_update_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('licensed_instance_id')->constrained();
            $table->foreignId('requested_by')->constrained('users');
            $table->foreignId('support_conversation_id')->nullable()->constrained('support_conversations');
            $table->text('description');
            $table->enum('status', ['open', 'shipped', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohurt_update_requests');
    }
};
