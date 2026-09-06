<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TODO: create the items table with columns:
        //   id, name (string), price (decimal/float), stock (integer), timestamps
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            // TODO: add name, price, stock
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
