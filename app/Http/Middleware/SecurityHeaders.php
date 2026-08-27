<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
class SecurityHeaders { public function handle(Request $request, Closure $next): Response { $r=$next($request); foreach([
 'X-Content-Type-Options'=>'nosniff','Referrer-Policy'=>'strict-origin-when-cross-origin','X-Frame-Options'=>'SAMEORIGIN','Permissions-Policy'=>'camera=(), microphone=(), geolocation=()','Content-Security-Policy'=>"default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://code.jquery.com; font-src 'self' data: https:; frame-ancestors 'self'; base-uri 'self'; form-action 'self'" ] as $k=>$v)$r->headers->set($k,$v); if(app()->environment('production'))$r->headers->set('Strict-Transport-Security','max-age=31536000; includeSubDomains'); return $r; } }
