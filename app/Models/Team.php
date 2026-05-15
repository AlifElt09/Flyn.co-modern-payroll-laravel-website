<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'invite_code', 'budget', 'payroll_date'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function payrollRequests()
    {
        return $this->hasMany(PayrollRequest::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
