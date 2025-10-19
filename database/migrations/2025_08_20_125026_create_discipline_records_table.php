<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discipline_records', function (Blueprint $table) 
        {
           $table->id();
           $table->foreignId('student_id')
                 ->constrained('students')
                 ->onDelete('cascade');
           $table->date('date');
           $table->string('violation_type');
           $table->text('remarks')->nullable();
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('discipline_records');
    }
};
