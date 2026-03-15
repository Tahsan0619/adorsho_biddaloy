<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->string('school_name_bn')->nullable();
            $table->string('school_code', 50)->nullable();
            $table->string('eiin_number', 50)->nullable();
            $table->string('logo')->nullable();
            $table->string('building_image')->nullable();
            $table->text('address')->nullable();
            $table->string('thana', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 100)->nullable();
            $table->year('established_year')->nullable();
            $table->unsignedBigInteger('head_teacher_id')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->text('history')->nullable();
            $table->text('google_map_embed')->nullable();
            $table->string('sms_api_key')->nullable();
            $table->string('sms_sender_id', 50)->nullable();
            $table->string('smtp_host', 100)->nullable();
            $table->smallInteger('smtp_port')->nullable();
            $table->string('smtp_username', 100)->nullable();
            $table->string('smtp_password')->nullable();
            $table->string('primary_color', 10)->default('#1a56db');
            $table->string('currency', 10)->default('BDT');
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('school_settings');
    }
};
