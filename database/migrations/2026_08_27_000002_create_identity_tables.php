<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void{
 Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('phone',20)->unique();$t->string('email')->nullable()->unique();$t->string('password')->nullable();$t->boolean('is_platform_admin')->default(false);$t->boolean('is_active')->default(true);$t->rememberToken();$t->timestamps();});
 Schema::create('roles',function(Blueprint $t){$t->id();$t->foreignId('tenant_id')->nullable()->constrained()->cascadeOnDelete();$t->string('name');$t->string('slug');$t->timestamps();$t->unique(['tenant_id','slug']);});
 Schema::create('permissions',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->string('description')->nullable();$t->timestamps();});
 Schema::create('permission_role',function(Blueprint $t){$t->foreignId('permission_id')->constrained()->cascadeOnDelete();$t->foreignId('role_id')->constrained()->cascadeOnDelete();$t->timestamps();$t->primary(['permission_id','role_id']);});
 Schema::create('role_user',function(Blueprint $t){$t->foreignId('role_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->timestamps();$t->primary(['role_id','user_id']);});
 Schema::create('sessions',function(Blueprint $t){$t->string('id')->primary();$t->foreignId('user_id')->nullable()->index();$t->string('ip_address',45)->nullable();$t->text('user_agent')->nullable();$t->longText('payload');$t->integer('last_activity')->index();});
 Schema::create('password_reset_tokens',function(Blueprint $t){$t->string('email')->primary();$t->string('token');$t->timestamp('created_at')->nullable();});
 }
 public function down():void{Schema::dropIfExists('password_reset_tokens');Schema::dropIfExists('sessions');Schema::dropIfExists('role_user');Schema::dropIfExists('permission_role');Schema::dropIfExists('permissions');Schema::dropIfExists('roles');Schema::dropIfExists('users');}};
