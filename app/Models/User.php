<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
 use HasFactory, Notifiable;
 protected $fillable=['name','phone','email','password','is_platform_admin','is_active'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['is_platform_admin'=>'boolean','is_active'=>'boolean','password'=>'hashed']; }
 public function roles(){ return $this->belongsToMany(Role::class)->withTimestamps(); }
 public function hasPermission(string $permission): bool { if($this->is_platform_admin) return true; return $this->roles()->whereHas('permissions',fn($q)=>$q->where('name',$permission))->exists(); }
}
