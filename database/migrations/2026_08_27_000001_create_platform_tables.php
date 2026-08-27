<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void{
 Schema::create('tenants',function(Blueprint $t){$t->id();$t->uuid('uuid')->unique();$t->string('name');$t->string('slug')->unique();$t->enum('status',['provisioning','active','suspended','archived'])->index();$t->string('database_name')->unique();$t->string('primary_domain')->nullable();$t->json('settings')->nullable();$t->timestamps();$t->softDeletes();});
 Schema::create('tenant_domains',function(Blueprint $t){$t->id();$t->foreignId('tenant_id')->constrained()->cascadeOnDelete();$t->string('domain')->unique();$t->boolean('is_primary')->default(false);$t->timestamp('verified_at')->nullable();$t->timestamps();});
 Schema::create('modules',function(Blueprint $t){$t->id();$t->string('name');$t->string('slug')->unique();$t->text('description')->nullable();$t->string('version',20)->default('1.0.0');$t->boolean('is_core')->default(false);$t->timestamps();});
 Schema::create('tenant_modules',function(Blueprint $t){$t->id();$t->foreignId('tenant_id')->constrained()->cascadeOnDelete();$t->foreignId('module_id')->constrained()->cascadeOnDelete();$t->boolean('enabled')->default(false);$t->json('config')->nullable();$t->timestamps();$t->unique(['tenant_id','module_id']);});
 }
 public function down():void{Schema::dropIfExists('tenant_modules');Schema::dropIfExists('modules');Schema::dropIfExists('tenant_domains');Schema::dropIfExists('tenants');}};
