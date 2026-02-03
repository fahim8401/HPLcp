<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users Table with RBAC
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'operator', 'support', 'readonly'])->default('readonly');
            $table->boolean('two_factor_enabled')->default(false);
            $table->string('two_factor_secret')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Tenants Table
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users'); // Owner (if applicable)
            $table->string('username')->unique(); // Linux user
            $table->string('domain')->unique();
            $table->string('status')->default('creating'); // creating, active, suspended, deleted
            $table->string('package')->default('basic');
            $table->json('config')->nullable(); // PHP version, limits, etc.
            $table->timestamps();
            $table->softDeletes();
        });

        // Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('action'); // e.g., 'tenant.create'
            $table->ipAddress('ip_address');
            $table->json('payload'); // Request data
            $table->json('changes')->nullable(); // Before/After
            $table->timestamps();
        });
        
        // Jobs table (standard Laravel)
        Schema::create('jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');
    }
};
