<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $table = 'Users';


    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'active',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

  
    protected $casts = [
        'active' => 'boolean',
    ];

 
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }


    public function technicians()
    {
        return $this->belongsToMany(
            User::class,                     
            'SupervisorTechnicians',         
            'supervisor_id',                 
            'technician_id'                  
        );
    }


    public function supervisors()
    {
        return $this->belongsToMany(
            User::class,
            'SupervisorTechnicians',
            'technician_id',
            'supervisor_id'
        );
    }


    public function visitsAsTechnician()
    {
        return $this->hasMany(Visit::class, 'technician_id');
    }


    public function visitsAsSupervisor()
    {
        return $this->hasMany(Visit::class, 'supervisor_id');
    }


    public function setPasswordAttribute($value)
    {
        if (!empty($value) && strlen($value) < 60) { 
            $this->attributes['password'] = bcrypt($value);
        }
    }


    public function hasRole($roles)
    {
        if (is_string($roles)) {
            return $this->role?->name === $roles;
        }
        return in_array($this->role?->name, $roles);
    }
}
