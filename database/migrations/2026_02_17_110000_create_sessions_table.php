<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_id_code')->nullable();
            $table->date('session_date');
            $table->integer('duration_minutes')->nullable();
            $table->string('session_type'); // initial_eval, follow_up, crisis, court_ordered
            $table->string('clinician')->default('Dr. Sarah Mitchell');
            $table->string('status')->default('draft'); // draft, processing, completed, reviewed
            $table->text('transcript')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_sessions');
    }
};
