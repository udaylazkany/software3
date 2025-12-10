<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\superAdmin;
use app\Models\Employee;

class Admin extends Model
{
    use HasFactory;
    protected $fillable = ['name','email','password',];
    protected $hidden=['password'];
    public function superAdmin()
    {
        return $this->belongsTo(SuperAdmin::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
