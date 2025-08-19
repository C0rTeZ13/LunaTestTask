<?php

namespace App\Rules;

use App\Models\Building;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;

class NoOverlappingSlotsRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_array($value)) {
            $fail("Слоты должны быть массивом.");
            return;
        }

        $count = count($value);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                try {
                    $startA = Carbon::parse($value[$i]['start_time'] ?? null);
                    $endA = Carbon::parse($value[$i]['end_time'] ?? null);
                    $startB = Carbon::parse($value[$j]['start_time'] ?? null);
                    $endB = Carbon::parse($value[$j]['end_time'] ?? null);
                } catch (\Exception) {
                    continue;
                }

                if ($startA < $endB && $startB < $endA) {
                    $fail("Слоты $i и $j перекрываются.");
                    return;
                }
            }
        }

        foreach ($value as $index => $slot) {
            if (empty($slot['start_time']) || empty($slot['end_time'])) {
                continue;
            }

            try {
                $start = Carbon::parse($slot['start_time']);
                $end = Carbon::parse($slot['end_time']);
            } catch (\Exception) {
                continue;
            }

            $conflict = Building::query()
                ->where(function ($q) use ($start, $end) {
                    $q->where('start_time', '<', $end)
                        ->where('end_time', '>', $start);
                })
                ->exists();

            if ($conflict) {
                $fail("Слот с индексом {$index} пересекается с уже существующим.");
            }
        }
    }
}
