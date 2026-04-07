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
        Schema::create('business_verifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_usaha');
            $table->string('nib');
            $table->string('npwp');
            $table->bigInteger('omzet_bulanan')->default(0);
            $table->integer('jumlah_karyawan')->default(0);
            $table->integer('lama_usaha_tahun');
            $table->enum('status', ['draft', 'submitted', 'verified', 'rejected'])->default('submitted');
            $table->string('rejected_reason')->nullable();
            $table->foreignUuid('verified_by_user_id')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_verifications');
    }
};
