<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 15)->unique();
            $table->string('address');
            $table->string('customer_type', 20);
            $table->foreignId('reward_id')->nullable()->constrained('rewards')->nullOnDelete();
            $table->string('reward_name_snapshot')->nullable();
            $table->text('reward_description_snapshot')->nullable();
            $table->unsignedTinyInteger('envelope_index')->nullable();
            $table->string('claim_code', 24)->nullable()->unique();
            $table->timestamp('opened_at')->nullable();
            $table->boolean('is_claimed')->default(false);
            $table->timestamp('claimed_at')->nullable();
            $table->timestamps();

            $table->index('customer_type');
            $table->index('opened_at');
            $table->index('is_claimed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
