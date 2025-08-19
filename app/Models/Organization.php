<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\OrganizationFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $name
 *
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 *
 * @property-read Building $building
 * @property-read Collection<Phone> $phones
 * @property-read Collection<Activity>|null $activities
 */
class Organization extends Model
{
    use HasFactory;

    protected $table = 'organizations';

    protected $fillable = [
        'name',
    ];

    public function building(): HasOne
    {
        return $this->hasOne(Building::class, 'organization_id', 'id');
    }

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class, 'organization_id', 'id');
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(
            Activity::class,
            'activity_organization',
            'organization_id',
            'activity_id'
        );
    }

    public static function factory(): OrganizationFactory
    {
        return new OrganizationFactory();
    }
}