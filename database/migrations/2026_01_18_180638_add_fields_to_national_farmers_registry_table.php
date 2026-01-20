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
        Schema::table('national_farmers_registry', function (Blueprint $table) {
        $table->string('first_name_fr') ;
        $table->string('last_name_fr') ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('national_farmers_registry', function (Blueprint $table) {
            //
        });
    }
};
