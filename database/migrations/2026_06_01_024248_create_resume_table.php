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
        Schema::create('resume', function (Blueprint $table) {

            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('status')->default('pending');
            $table->string('url')->nullable();
            $table->json('history')->nullable();
            
            // Khóa ngoại liên kết với bảng jobs
           $table->foreignId('job_id')->nullable()->constrained('jobs')->nullOnDelete();
            // khóa ngoại để liên kết với bảng users
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume');
    }
};
