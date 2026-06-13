<?php

namespace App\Support;

use Carbon\CarbonInterface;

class ProviderAvailability
{
    public const DAYS = [
        'monday' => 'Senin',
        'tuesday' => 'Selasa',
        'wednesday' => 'Rabu',
        'thursday' => 'Kamis',
        'friday' => 'Jumat',
        'saturday' => 'Sabtu',
        'sunday' => 'Minggu',
    ];

    /**
     * @param  array<string, mixed>|null  $schedule
     * @return array<string, array{enabled: bool, start: string, end: string}>
     */
    public static function normalize(?array $schedule): array
    {
        $normalized = [];

        foreach (self::DAYS as $key => $label) {
            $day = is_array($schedule[$key] ?? null) ? $schedule[$key] : [];

            $normalized[$key] = [
                'enabled' => filter_var($day['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'start' => self::timeOrDefault($day['start'] ?? null, '08:00'),
                'end' => self::timeOrDefault($day['end'] ?? null, '17:00'),
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>|null  $schedule
     */
    public static function isAvailableAt(?array $schedule, CarbonInterface $date): bool
    {
        if ($schedule === null || $schedule === []) {
            return true;
        }

        $normalized = self::normalize($schedule);
        $dayKey = strtolower($date->englishDayOfWeek);
        $day = $normalized[$dayKey] ?? null;

        if (! $day || ! $day['enabled']) {
            return false;
        }

        $time = $date->format('H:i');

        return $time >= $day['start'] && $time <= $day['end'];
    }

    /**
     * @param  array<string, mixed>|null  $schedule
     * @return array<int, string>
     */
    public static function display(?array $schedule): array
    {
        if ($schedule === null || $schedule === []) {
            return [];
        }

        return collect(self::normalize($schedule))
            ->filter(fn (array $day): bool => $day['enabled'])
            ->map(fn (array $day, string $key): string => self::DAYS[$key].', '.$day['start'].'-'.$day['end'])
            ->values()
            ->all();
    }

    private static function timeOrDefault(mixed $value, string $default): string
    {
        if (is_string($value) && preg_match('/^\d{2}:\d{2}$/', $value)) {
            return $value;
        }

        return $default;
    }
}
