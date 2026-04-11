<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_subscriptions', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();

            $table->string('tenant_id', 191)->index();


            $table->unsignedBigInteger('subscription_plan_id')->nullable()->index();

            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->date('started_at');
            $table->date('expires_at');
            $table->decimal('price_paid', 10, 2)->nullable();
            $table->json('plan_features')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_subscriptions');
    }
};
