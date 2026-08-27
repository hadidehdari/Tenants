<?php
namespace Tests\Feature;
use Tests\TestCase;
class SecurityInvariantTest extends TestCase { public function test_health_endpoint_works():void{$this->getJson('/api/v1/health')->assertOk()->assertJson(['ok'=>true]);} public function test_security_headers_exist():void{$this->get('/')->assertHeader('X-Content-Type-Options','nosniff')->assertHeader('X-Frame-Options','SAMEORIGIN');} }
