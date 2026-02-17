<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('clinical_sessions')->cascadeOnDelete();
            $table->string('report_type'); // psychological_evaluation, progress_note, treatment_plan, risk_assessment
            $table->string('title');
            $table->string('status')->default('generating'); // generating, draft, finalized, signed
            $table->json('sections')->nullable(); // structured report sections
            $table->text('summary')->nullable();
            $table->text('clinical_impressions')->nullable();
            $table->text('recommendations')->nullable();
            $table->json('diagnoses')->nullable(); // DSM-5 codes
            $table->integer('risk_level')->nullable(); // 1-5
            $table->string('risk_factors')->nullable();
            $table->string('signed_by')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
