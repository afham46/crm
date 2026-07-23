<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasPermissions as HasPermissionsTrait;

class Role extends Model
{
    use HasPermissionsTrait;
    protected $table = 'roles';

    public function user()
    {
        return $this->hasMany(User::class);
    }
    public function users()
{
    return $this->belongsToMany(User::class);
}
public function permissions()
{
    return $this->belongsToMany(Permission::class, 'role_has_permissions');
}
    protected $fillable = [

        'name',
        'guard_name',



    ];
}
