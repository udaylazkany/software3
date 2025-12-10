<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin;

class superAdmin extends Model
{
    use HasFactory;
    protected $table="super_admins";
    protected $fillable = ['name','email','password'];
    protected $hidden = ['password'];
    public function Admain()
    {
        return $this->hasMany(Admin::class);
    }
}
