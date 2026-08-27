<?php
namespace App\Services;
use App\Models\{Tenant,TenantDomain,Module}; use Illuminate\Support\Facades\{DB,Artisan}; use Illuminate\Support\Str; use Throwable;
class TenantProvisioner {
 public function create(array $data): Tenant {
  return DB::transaction(function() use($data){
   $slug=Str::slug($data['slug']); abort_if($slug==='',422,'Invalid slug');
   $db=config('tenancy.database_prefix').str_replace('-','_',$slug).'_'.substr(str_replace('-','',(string)Str::uuid()),0,8);
   $tenant=Tenant::create(['uuid'=>(string)Str::uuid(),'name'=>$data['name'],'slug'=>$slug,'status'=>'provisioning','database_name'=>$db,'primary_domain'=>strtolower($data['domain']),'settings'=>[]]);
   TenantDomain::create(['tenant_id'=>$tenant->id,'domain'=>strtolower($data['domain']),'is_primary'=>true]);
   $this->createDatabase($db);
   $tenant->modules()->sync(Module::where('is_core',true)->pluck('id')->mapWithKeys(fn($id)=>[$id=>['enabled'=>true]])->all());
   $tenant->update(['status'=>'active']);
   app(AuditService::class)->log('tenant.created',$tenant,[],['name'=>$tenant->name,'domain'=>$tenant->primary_domain]);
   return $tenant->fresh();
  });
 }
 private function createDatabase(string $db): void { if(!preg_match('/^[a-zA-Z0-9_]+$/',$db)) throw new \InvalidArgumentException('Unsafe database name'); DB::statement("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"); }
}
