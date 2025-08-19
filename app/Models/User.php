<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use \Illuminate\Foundation\Auth\User as Authenticated;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $name
 * @property string $api_token
 *
 * @property-read CarbonInterface|null $created_at
 * @property-read CarbonInterface|null $updated_at
 *
 */
class User extends Authenticated
{
    use HasFactory;

    protected $table = 'users';

    public static function factory(): UserFactory
    {
        return new UserFactory();
    }
}
