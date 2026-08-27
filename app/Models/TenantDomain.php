<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TenantDomain extends Model { protected $fillable=['tenant_id','domain','is_primary','verified_at']; protected function casts():array{return ['is_primary'=>'boolean','verified_at'=>'datetime'];} public function tenant(){return $this->belongsTo(Tenant::class);} }
