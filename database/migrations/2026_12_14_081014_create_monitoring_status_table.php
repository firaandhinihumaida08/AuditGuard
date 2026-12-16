<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('service_name'); // contoh: Network Traffic Monitoring, WAF, dll
            $table->enum('status', ['Active', 'Inactive', 'Warning'])->default('Active');
            $table->timestamp('last_scan_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_statuses');
    }
};