<?php

namespace App\Shared\Infrastructure\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property string $id
 * @property string $first_name
 * @property string $last_name
 * @property string $middle_name
 * @property string $email
 * @property string $password
 */
class EloquentUser extends User
{
    use HasApiTokens;
    use SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'users';

    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'password',
    ];
}
