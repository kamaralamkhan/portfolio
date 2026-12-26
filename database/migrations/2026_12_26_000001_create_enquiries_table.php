<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('enquiries')) {
            Schema::create('enquiries', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('email', 160);
                $table->string('company', 160)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('service', 120)->nullable();
                $table->string('budget', 80)->nullable();
                $table->text('message');
                $table->string('ip_address', 64)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
