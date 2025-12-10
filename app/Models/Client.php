<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\operation;

class Client extends Model
{
    use HasFactory;
    protected $fillable = ['firstName','lastName','birthDay','pId','statusClient'];
    public function operation()
    {
        return $this->hasMany(operation::class);
    }
}
