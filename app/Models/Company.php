<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['name', 'email', 'logo', 'website'];

    const ValidationRules = [
        'name' => 'required|string|min:3',
        'email' => 'nullable|email',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048|dimensions:min_width=100,min_height=100',
        'website' => 'nullable|string|max:255',
    ];

    const PAGINATE = 10;

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
