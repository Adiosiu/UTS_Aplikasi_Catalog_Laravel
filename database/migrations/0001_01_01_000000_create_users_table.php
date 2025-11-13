<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // === TABEL USERS ===
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // line 14
            $table->string('name'); // line 15
            $table->string('email')->unique(); // line 16
            $table->timestamp('email_verified_at')->nullable(); // line 17
            $table->string('password'); // line 18
            $table->string('role')->default('user'); // line 19 <-- tambahkan ini
            $table->rememberToken(); // line 20
            $table->timestamps(); // line 21
        });

        // === TABEL PASSWORD RESET TOKENS ===
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // line 26
            $table->string('token'); // line 27
            $table->timestamp('created_at')->nullable(); // line 28
        });

        // === TABEL SESSIONS ===
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // line 33
            $table->foreignId('user_id')->nullable()->index(); // line 34
            $table->string('ip_address', 45)->nullable(); // line 35
            $table->text('user_agent')->nullable(); // line 36
            $table->longText('payload'); // line 37
            $table->integer('last_activity')->index(); // line 38
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions'); // line 46
        Schema::dropIfExists('password_reset_tokens'); // line 47
        Schema::dropIfExists('users'); // line 48
    }
};
