<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0417_record', function (Blueprint $table) {
            $table->id();
            $table->string('property_code');
            $table->string('address_line');
            $table->decimal('listing_price', 12, 2)->default(0);
            $table->dateTime('window_end')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0417_record');
    }
};
