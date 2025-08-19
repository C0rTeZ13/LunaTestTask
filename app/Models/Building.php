<?php

namespace App\Models;

use App\Common\Data\AddressData;
use Carbon\CarbonInterface;
use Database\Factories\BuildingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $organization_id
 * @property AddressData $address
 * @property string $latitude
 * @property string $longitude
 *
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 *
 * @property-read Organization $organization
 */
class Building extends Model
{
    use HasFactory;

    protected $table = 'buildings';

    protected $fillable = [
        'organization_id',
        'address',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'address' => AddressData::class,
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public static function factory(): BuildingFactory
    {
        return new BuildingFactory();
    }
}
