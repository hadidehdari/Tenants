<?php
namespace App\Services;
use App\Models\{Tenant,TenantDomain,Module};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;
class TenantProvisioner {
 public function create(array $data): Tenant {
  $slug=Str::slug($data['slug']);
  abort_if($slug==='',422,'Invalid slug');
  $prefix=(string)config('tenancy.database_prefix');
  $db=$prefix.str_replace('-','_',$slug).'_'.substr(str_replace('-','',(string)Str::uuid()),0,8);
  if(!preg_match('/^[a-zA-Z0-9_]+$/',$db) || !str_starts_with($db,$prefix)) throw new \InvalidArgumentException('Unsafe database name');
  $this->createDatabase($db);
  try {
   return DB::transaction(function() use($data,$slug,$db){
    $tenant=Tenant::create(['uuid'=>(string)Str::uuid(),'name'=>$data['name'],'slug'=>$slug,'status'=>'provisioning','database_name'=>$db,'primary_domain'=>strtolower($data['domain']),'settings'=>[]]);
    TenantDomain::create(['tenant_id'=>$tenant->id,'domain'=>strtolower($data['domain']),'is_primary'=>true]);
    $tenant->modules()->sync(Module::where('is_core',true)->pluck('id')->mapWithKeys(fn($id)=>[$id=>['enabled'=>true]])->all());
    $tenant->update(['status'=>'active']);
    app(AuditService::class)->log('tenant.created',$tenant,[],['name'=>$tenant->name,'domain'=>$tenant->primary_domain,'database'=>$db]);
    return $tenant->fresh();
   });
  } catch(Throwable $e) { $this->dropDatabase($db); throw $e; }
 }
 private function createDatabase(string $db): void { DB::statement("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"); }
 private function dropDatabase(string $db): void { if(preg_match('/^[a-zA-Z0-9_]+$/',$db) && str_starts_with($db,(string)config('tenancy.database_prefix'))) DB::statement("DROP DATABASE IF EXISTS `$db`"); }
}
