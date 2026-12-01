<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('skill_id')->nullable()->after('opportunity_id')->constrained('skills')->nullOnDelete();
            $table->string('availability')->default('Available Immediately')->after('skill_id');
            $table->text('motivation')->nullable()->after('availability');
            $table->text('admin_remarks')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['skill_id']);
            $table->dropColumn(['skill_id', 'availability', 'motivation', 'admin_remarks']);
        });
    }
};