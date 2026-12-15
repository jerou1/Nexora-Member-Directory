<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('group_members', function(Blueprint $table) { $table->text('bio')->nullable(); foreach(['photo_url','facebook_url','github_url','linkedin_url'] as $field) $table->string($field,2048)->nullable(); }); }
 public function down(): void { Schema::table('group_members', fn(Blueprint $table) => $table->dropColumn(['bio','photo_url','facebook_url','github_url','linkedin_url'])); }
};
