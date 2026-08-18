<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApprenticesTable extends Migration
{
public function up(): void
{
    Schema::create('apprentices', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('cell_number');
        $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
        $table->foreignId('computer_id')->nullable()->constrained('computers')->onDelete('set null');
        $table->timestamps();
    });
}
}
