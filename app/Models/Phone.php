<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\PhoneFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * @property int $id
 * @property int $organization_id
 * @property string $number
 *
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 *
 * @property-read Organization $organization
 */
class Phone extends Model
{
    use HasFactory;

    protected $table = 'phones';

    protected $fillable = [
        'organization_id',
        'number',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public static function factory(): PhoneFactory
    {
        return new PhoneFactory();
    }
}
