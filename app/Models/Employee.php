<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\Admin;
use app\Models\operation;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = ['name','email','password'];
    protected $hidden=['password'];
    public function Admin()
    {
        return $this->belongsTo(Admin::class);
    }
    public function operation()
    {
        return $this->hasMany(operation::class);
    }
}
