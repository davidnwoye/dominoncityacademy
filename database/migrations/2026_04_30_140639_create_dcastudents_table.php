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
        Schema::create('dcastudents', function (Blueprint $table) {
            $table->id();
            $table->string('date');
            $table->string('surname');

            $table->string('othername');
            $table->string('address');
            $table->string('reason');
            $table->string('email');
            $table->string('phone');
            $table->string('occupation');
            $table->string('gender');
            $table->string('marital');
            $table->string('dob');
            $table->string('bornAgain');
            $table->string('when');
            $table->string('baptism');
            $table->string('classType');
            $table->string('nextOfKin');
            $table->string('department');
          
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dcastudents');
    }
};
