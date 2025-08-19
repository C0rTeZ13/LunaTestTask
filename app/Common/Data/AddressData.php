<?php

namespace App\Common\Data;

use Database\Factories\AddressDataFactory;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Fluent;

/**
 * @property string|null $address_string
 * @property string|null $country_code
 * @property string|null $post_index
 * @property string|null $region
 * @property string|null $region_guid
 * @property string|null $area
 * @property string|null $area_guid
 * @property string|null $city
 * @property string|null $city_guid
 * @property string|null $street
 * @property string|null $house
 * @property string|null $block
 * @property string|null $flat
 * @property string|null $floor
 * @property string|null $porch
 * @property string|null $intercom
 */
class AddressData extends Fluent implements Castable
{
    public static function rules(): array
    {
        return [
            "address_string" => ['nullable', 'string'],
            "country_code" => ['nullable', 'string'],
            "post_index" => ['nullable', 'string'],
            "region" => ['nullable', 'string'],
            "region_guid" => ['nullable', 'string'],
            "area" => ['nullable', 'string'],
            "area_guid" => ['nullable', 'string'],
            "city" => ['nullable', 'string'],
            "city_guid" => ['nullable', 'string'],
            "street" => ['nullable', 'string'],
            "house" => ['nullable', 'string'],
            "block" => ['nullable', 'string'],
            "flat" => ['nullable', 'string'],
            "floor" => ['nullable', 'string'],
            "porch" => ['nullable', 'string'],
            "intercom" => ['nullable', 'string'],
        ];
    }

    public function toArray(): array
    {
        return array_intersect_key($this->attributes, self::rules());
    }

    public static function factory(): AddressDataFactory
    {
        return AddressDataFactory::new();
    }

    public static function castUsing(array $arguments): CastsAttributes
    {
        return new class () implements CastsAttributes {
            public function get($model, string $key, mixed $value, array $attributes): ?AddressData
            {
                return isset($attributes[$key]) ? new AddressData(json_decode($attributes[$key])) : null;
            }

            public function set($model, string $key, mixed $value, array $attributes): ?string
            {
                return match (true) {
                    is_array($value) => (new AddressData($value))->toJson(),
                    $value instanceof AddressData => $value->toJson(),
                    default => null,
                };
            }
        };
    }
}
