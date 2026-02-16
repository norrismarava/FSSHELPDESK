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
        // Change fault_description to use predefined service types
        // We keep it as a string/varchar to store the selected option value
        // The options are validated at the controller level
        Schema::table('call_logs', function (Blueprint $table) {
            $table->string('fault_description', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('call_logs', function (Blueprint $table) {
            $table->text('fault_description')->change();
        });
    }
};
