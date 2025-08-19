<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * @property int $id
 * @property string $name
 * @property int $parent_id
 *
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 *
 * @property-read Activity|null $parent
 * @property-read Collection<Activity>|null $children
 * @property-read Collection<Organization>|null $organizations
 */
class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (Activity $activity) {
            if ($activity->parent_id) {
                $depth = $activity->calculateDepth();

                if ($depth > 3) {
                    throw new InvalidArgumentException('Максимальная вложенность для Activity — 3 уровня.');
                }
            }
        });
    }

    public function calculateDepth(): int
    {
        $depth = 1;
        $parent = $this->parent;

        while ($parent) {
            $depth++;
            $parent = $parent->parent;

            if ($depth > 3) {
                break;
            }
        }

        return $depth;
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Activity::class, 'parent_id');
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(
            Organization::class,
            'activity_organization',
            'activity_id',
            'organization_id'
        );
    }

    public static function factory(): ActivityFactory
    {
        return new ActivityFactory();
    }
}
