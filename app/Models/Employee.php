<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = ['first_name', 'last_name', 'company_id', 'email', 'phone'];

    const ValidationRules = [
        'first_name' => 'required|string|min:3|regex:/^[\pL\s\-]+$/u',
        'last_name' => 'required|string|min:2|regex:/^[\pL\s\-]+$/u',
        'company_id' => 'required|exists:companies,id',
        'email' => 'nullable|email|unique:employees,email',        
        'phone_country' => 'nullable|string',
        'phone' => 'nullable|string|regex:/^\d+$/',
    ];

    const PAGINATE = 10;

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
