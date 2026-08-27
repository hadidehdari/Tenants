<?php
use App\Models\{User,Module,Permission};
foreach([
 ['Core','core',true],['Tenancy','tenancy',true],['Identity & RBAC','identity',true],['Audit','audit',true],['Security','security',true],['CMS','cms',false],['Campaigns','campaigns',false],['Donations','donations',false],['Services','services',false],['CRM','crm',false],['VoIP','voip',false]
] as [$name,$slug,$core]) Module::firstOrCreate(['slug'=>$slug],['name'=>$name,'is_core'=>$core,'version'=>'1.0.0']);
foreach(['tenant.manage','user.manage','role.manage','audit.view','security.view','module.manage'] as $p) Permission::firstOrCreate(['name'=>$p]);
User::firstOrCreate(['phone'=>env('PLATFORM_ADMIN_PHONE','09120000000')],['name'=>'Platform Admin','password'=>null,'is_platform_admin'=>true,'is_active'=>true]);
