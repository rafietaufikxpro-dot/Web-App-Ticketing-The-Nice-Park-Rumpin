<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'petugas_loket', 'staf_marketing', 'customer') NOT NULL DEFAULT 'customer'");
        }

        if (! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('role');
            });
        }

        Schema::table('e_tickets', function (Blueprint $table) {
            if (! Schema::hasColumn('e_tickets', 'checked_in_by')) {
                $table->foreignId('checked_in_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
                $table->timestamp('checked_in_at')->nullable()->after('checked_in_by');
            }
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('description');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');

        Schema::table('e_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('e_tickets', 'checked_in_by')) {
                $table->dropConstrainedForeignId('checked_in_by');
                $table->dropColumn('checked_in_at');
            }
        });
    }
};
