<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->renameColumn('stripe_id', 'provider_id');
        });
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->unique('provider_id');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropUnique(['provider_id']);
            $table->renameColumn('provider_id', 'stripe_id');
        });
    }
};
