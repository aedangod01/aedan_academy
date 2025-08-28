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
        Schema::create('masters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nat_code');
            
            $table->string('phone');
            $table->text('address');
            $table->enum('degree', [
                'دیپلم',
                ' فوق دیپلم',
                'کارشناسی',
                'کارشناسی ارشد ',
                'دکتری',
            ]);
            $table->string('paycart');
            $table->integer('pay');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masters');
    }
};
