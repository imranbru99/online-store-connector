<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0040_party', function (Blueprint $table) {
            $table->id();
            $table->string('shopper_name');
            $table->string('loyalty_code');
            $table->unsignedInteger('visit_count')->default(0);
            $table->string('preferred_aisle');
            $table->string('owner_name');
            $table->string('location_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0040_party');
    }
};
