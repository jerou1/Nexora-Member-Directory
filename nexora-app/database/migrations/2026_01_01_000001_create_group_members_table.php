<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('group_members', function(Blueprint $table) { $table->id(); $table->string('fullname'); $table->integer('age'); $table->string('email'); $table->string('course'); $table->string('role'); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('group_members'); }
};
