<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
        public function up(): void
    {

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('fullname');
            $table->string('email')->unique(); // for login
            $table->string('password');        // store hashed password
            $table->string('course')->nullable();
            $table->string('department')->nullable();
            $table->rememberToken();           // for "remember me" functionality
            $table->timestamps();
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }

};
