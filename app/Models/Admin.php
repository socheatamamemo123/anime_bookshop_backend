<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Support\Str;

class Admin extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'admins';

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'role',
        'status',
        'api_token',
    ];

    protected $hidden = [
        'password',
        'api_token',
    ];

    public function generateToken(): string
    {
        $this->api_token = Str::random(60);
        $this->save();
        return $this->api_token;
    }
}
