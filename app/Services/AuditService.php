<?php
namespace App\Services;
use App\Models\AuditLog; use Illuminate\Support\Str;
class AuditService { public function log(string $event, mixed $model=null, array $old=[], array $new=[]): void { $request=request(); AuditLog::create(['tenant_id'=>app()->bound('currentTenant')?app('currentTenant')->id:null,'user_id'=>auth()->id(),'event'=>$event,'auditable_type'=>$model?get_class($model):null,'auditable_id'=>$model?->getKey(),'old_values'=>$old ?: null,'new_values'=>$new ?: null,'ip_address'=>$request?->ip(),'user_agent'=>substr((string)$request?->userAgent(),0,1000),'request_id'=>$request?->headers->get('X-Request-ID',(string)Str::uuid()),'created_at'=>now()]); } }
