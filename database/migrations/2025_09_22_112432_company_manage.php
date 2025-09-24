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
        Schema::create('Company_manage', function (Blueprint $table) {
            $table->id();
            $table->string('companyname');
            $table->unsignedBigInteger('user_id'); // FK to companies
          
            $table->string('address');
            $table->string('industry');
            // $table->string('email')->unique();
           // $table->timestamp('email_verified_at')->nullable();
           // $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
           
            $table->string('status'); 
        });
    }

    /**
     * 
     * id (PK)

     * Reverse the migrations.
     */  
    public function down(): void
    {
        Schema::dropIfExists('Company_manage');
    }
};
