
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('name');
            $table->string('code')->unique();
            $table->string('url')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('inactive');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn([
                'name',
                'code',
                'url',
                'description',
                'status',
            ]);
        });
    }
};
