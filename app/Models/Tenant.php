<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Tenant extends Model {
 use SoftDeletes;
 protected $fillable=['uuid','name','slug','status','database_name','primary_domain','settings'];
 protected function casts(): array { return ['settings'=>'array']; }
 public function modules(){return $this->belongsToMany(Module::class,'tenant_modules')->withPivot(['enabled','config'])->withTimestamps();}
 public function domains(){return $this->hasMany(TenantDomain::class);}
 public function moduleEnabled(string $slug): bool { return $this->modules()->where('slug',$slug)->wherePivot('enabled',true)->exists(); }
}
