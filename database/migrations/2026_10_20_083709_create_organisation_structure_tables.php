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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('region_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('id');
            $table->string('phone', 20)->nullable()->after('email');
            $table->foreignId('company_id')->nullable()->after('phone')->constrained()->nullOnDelete();
            $table->foreignId('region_id')->nullable()->after('company_id')->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->after('region_id')->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('branch_id');
            $table->timestamp('locked_at')->nullable()->after('is_active');
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->string('description')->nullable()->after('name');
            $table->string('role_group')->after('description');
            $table->string('dashboard')->after('role_group');
            $table->boolean('is_active')->default(true)->after('dashboard');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn(['description', 'role_group', 'dashboard', 'is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
            $table->dropConstrainedForeignId('region_id');
            $table->dropConstrainedForeignId('company_id');
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'phone', 'is_active', 'locked_at']);
        });

        Schema::dropIfExists('branches');
        Schema::dropIfExists('regions');
        Schema::dropIfExists('companies');
    }
};
