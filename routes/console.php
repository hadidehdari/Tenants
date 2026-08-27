<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('tenants:status', function(){ $this->table(['Tenant','Status','Domain'], \App\Models\Tenant::all()->map(fn($t)=>[$t->name,$t->status,$t->primary_domain])->all()); })->purpose('Show tenant provisioning status');
