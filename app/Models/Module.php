<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Module extends Model { protected $fillable=['name','slug','description','version','is_core']; protected function casts():array{return ['is_core'=>'boolean'];} }
