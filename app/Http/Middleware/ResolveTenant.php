<?php
namespace App\Http\Middleware;
use App\Models\TenantDomain; use Closure; use Illuminate\Http\Request; use Illuminate\Support\Facades\App; use Symfony\Component\HttpFoundation\Response;
class ResolveTenant { public function handle(Request $request, Closure $next): Response { $host=strtolower($request->getHost()); $domain=TenantDomain::with('tenant')->where('domain',$host)->first(); abort_unless($domain && $domain->tenant && $domain->tenant->status==='active',404,'خیریه یافت نشد.'); App::instance('currentTenant',$domain->tenant); view()->share('currentTenant',$domain->tenant); return $next($request); } }
