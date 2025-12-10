<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Models\Client;
use app\Models\Employee;
class operation extends Model
{
    use HasFactory;
    protected $fillable = ['operationName','operationType','operationType','adminAccept','statusOperation','clientId','employeeId'];
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
