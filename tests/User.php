<?php

namespace Moe\Foundation\Tests;

use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Moe\Foundation\Traits\HasAccount;

class User extends Authenticatable implements MustVerifyEmail
{
    use CanResetPassword, HasAccount;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function sendEmailVerificationNotification(): void
    {
    }
}
