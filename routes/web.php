<?php
use Illuminate\Support\Facades\Route;
use App\Models\{Tenant,Module,AuditLog};
use App\Services\TenantProvisioner;
use Illuminate\Http\Request;

Route::get('/', fn()=>view('auth.login'))->name('login');
Route::post('/login/otp', function(Request $r){$r->validate(['phone'=>'required|string|max:20','code'=>'required|string|max:10']); abort_unless(!app()->environment('production') && config('tenancy.test_otp.enabled') && hash_equals((string)config('tenancy.test_otp.code'),(string)$r->code),422,'کد تأیید نامعتبر است.'); $u=\App\Models\User::where('phone',$r->phone)->where('is_active',true)->firstOrFail(); auth()->login($u,true); return redirect()->route($u->is_platform_admin?'admin.dashboard':'tenant.dashboard');})->middleware('throttle:5,1')->name('otp.login');
Route::post('/logout',function(Request $r){auth()->logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/');})->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function(){
 Route::get('/',function(){abort_unless(auth()->user()->is_platform_admin,403);return view('admin.dashboard',['tenants'=>Tenant::latest()->get(),'modules'=>Module::orderBy('name')->get(),'audits'=>AuditLog::latest('id')->limit(20)->get()]);})->name('dashboard');
 Route::post('/tenants',function(Request $r,TenantProvisioner $p){abort_unless(auth()->user()->is_platform_admin,403);$data=$r->validate(['name'=>'required|max:160','slug'=>'required|max:80','domain'=>'required|max:190|unique:tenant_domains,domain']);$p->create($data);return back()->with('ok','خیریه با موفقیت ایجاد شد.');})->name('tenants.create');
 Route::post('/tenants/{tenant}/modules/{module}',function(Tenant $tenant,Module $module){abort_unless(auth()->user()->is_platform_admin,403);$current=$tenant->modules()->where('module_id',$module->id)->first();$enabled=!($current?->pivot?->enabled ?? false);$tenant->modules()->syncWithoutDetaching([$module->id=>['enabled'=>$enabled]]);app(\App\Services\AuditService::class)->log('tenant.module.toggled',$tenant,[],['module'=>$module->slug,'enabled'=>$enabled]);return back();})->name('modules.toggle');
});
Route::middleware(['auth','tenant'])->get('/dashboard',fn()=>view('tenant.dashboard'))->name('tenant.dashboard');
