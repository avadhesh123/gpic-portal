<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. SCHOOLS TABLE ──
        if (!Schema::hasTable('schools')) {
            Schema::create('schools', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 20)->unique();
                $table->string('address')->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();
                $table->string('phone', 15)->nullable();
                $table->string('email')->nullable();
                $table->string('logo')->nullable();
                $table->string('principal_name')->nullable();
                $table->string('board', 50)->nullable();
                $table->string('plan', 20)->default('basic');
                $table->decimal('yearly_fee', 10, 2)->default(0);
                $table->date('subscription_start')->nullable();
                $table->date('subscription_end')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // ── 2. Add school_id & role to users ──
        if (!Schema::hasColumn('users', 'school_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
                $table->foreign('school_id')->references('id')->on('schools')->nullOnDelete();
            });
        }
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('admin')->after('email');
            });
        }

        // ── 3. Add school_id to major tables ──
        $tables = ['academic_sessions', 'classes', 'sections', 'subjects', 'students', 'staff',
                   'fee_invoices', 'attendances', 'notices', 'settings'];
        foreach ($tables as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, 'school_id')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->unsignedBigInteger('school_id')->nullable()->after('id');
                    $table->foreign('school_id')->references('id')->on('schools')->nullOnDelete();
                });
            }
        }

        // ── 4. FAMILIES TABLE ──
        if (!Schema::hasTable('families')) {
            Schema::create('families', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->nullable();
                $table->string('family_code', 20)->unique();
                $table->string('father_name');
                $table->string('mother_name')->nullable();
                $table->string('guardian_name')->nullable();
                $table->string('guardian_phone', 15)->nullable();
                $table->string('guardian_email')->nullable();
                $table->text('address')->nullable();
                $table->timestamps();
                $table->foreign('school_id')->references('id')->on('schools')->nullOnDelete();
            });
        }
        if (!Schema::hasColumn('students', 'family_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->unsignedBigInteger('family_id')->nullable()->after('academic_session_id');
                $table->foreign('family_id')->references('id')->on('families')->nullOnDelete();
            });
        }

        // ── 5. TRANSPORT TABLES ──
        if (!Schema::hasTable('transport_routes')) {
            Schema::create('transport_routes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->nullable();
                $table->string('route_name');
                $table->string('vehicle_number', 20)->nullable();
                $table->string('driver_name')->nullable();
                $table->string('driver_phone', 15)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->foreign('school_id')->references('id')->on('schools')->nullOnDelete();
            });
        }
        if (!Schema::hasTable('transport_stops')) {
            Schema::create('transport_stops', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transport_route_id')->constrained()->cascadeOnDelete();
                $table->string('stop_name');
                $table->integer('stop_order')->default(0);
                $table->decimal('monthly_fee', 10, 2)->default(0);
                $table->time('pickup_time')->nullable();
                $table->time('drop_time')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasColumn('students', 'transport_route_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->unsignedBigInteger('transport_route_id')->nullable();
                $table->unsignedBigInteger('transport_stop_id')->nullable();
                $table->foreign('transport_route_id')->references('id')->on('transport_routes')->nullOnDelete();
                $table->foreign('transport_stop_id')->references('id')->on('transport_stops')->nullOnDelete();
            });
        }

        // ── 6. SUBSCRIPTION PAYMENTS ──
        if (!Schema::hasTable('subscription_payments')) {
            Schema::create('subscription_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('school_id')->constrained();
                $table->decimal('amount', 10, 2);
                $table->string('payment_method', 50)->default('cash');
                $table->string('reference_no')->nullable();
                $table->date('payment_date');
                $table->date('period_start')->nullable();
                $table->date('period_end')->nullable();
                $table->string('status', 15)->default('paid');
                $table->string('notes')->nullable();
                $table->timestamps();
            });
        }

        // ── 7. Create default school & assign existing data ──
        if (DB::table('schools')->count() === 0) {
            $schoolId = DB::table('schools')->insertGetId([
                'name' => 'Global Public Inter College',
                'code' => 'GPIC001',
                'address' => 'Gola Gokarannath, Lakhimpur Kheri, UP',
                'city' => 'Gola Gokarannath',
                'state' => 'Uttar Pradesh',
                'plan' => 'premium',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('users')->whereNull('school_id')->update(['school_id' => $schoolId]);
            foreach ($tables as $t) {
                if (Schema::hasTable($t) && Schema::hasColumn($t, 'school_id')) {
                    DB::table($t)->whereNull('school_id')->update(['school_id' => $schoolId]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
        Schema::dropIfExists('transport_stops');
        Schema::dropIfExists('transport_routes');
        Schema::dropIfExists('families');
        Schema::dropIfExists('schools');
    }
};
