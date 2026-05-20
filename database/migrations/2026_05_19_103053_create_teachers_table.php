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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete;
            $table->string('name');
            $table->string('code');
            $table->string('status');//حاله العمل 
            $table->string('image');
            $table->string('type_job');
            $table->string('id_national');
            $table->string('phone_number');
            $table->string('graduated');
            $table->string('Specialization');
           $table->string('Job_title');
           $table->string('grade');//المرحله المثبت عليها 
           $table->date('data_graduated');//تاريخ التخرج 
            $table->date('Date_of_appointment');//تاريخ التعين 
          $table->date('Date_of_enrollment');//تاريخ الالتحاق بالمدرسه 
          $table->string('Job_staff');              //الوظيفه علي الكادر 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
