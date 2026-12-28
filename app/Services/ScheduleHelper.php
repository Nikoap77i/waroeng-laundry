<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class ScheduleHelper
{
    public static function isWeekend(CarbonInterface $date): bool
    {
        return $date->isFriday() || $date->isSaturday() || $date->isSunday();
    }

    public static function openingHoursFor(CarbonInterface $date): array
    {
        $key = self::isWeekend($date) ? 'weekend' : 'weekday';

        return config("waroeng.opening_hours.{$key}");
    }

    public static function isWithinOpeningHours(CarbonInterface $dateTime): bool
    {
        $hours = self::openingHoursFor($dateTime);
        $time = $dateTime->format('H:i');

        return $time >= $hours['open'] && $time <= $hours['close'];
    }

    public static function slotsForDate(CarbonInterface $date, ?CarbonInterface $now = null): array
    {
        $now ??= now();
        $isWeekend = self::isWeekend($date);
        $isToday = $date->isSameDay($now);
        $isPastDate = $date->copy()->startOfDay()->lt($now->copy()->startOfDay());
        $currentTime = $now->format('H:i');

        $result = [];
        foreach (config('waroeng.time_slots') as $key => $slot) {
            $end = $isWeekend ? $slot['end_weekend'] : $slot['end_weekday'];
            $startDisplay = str_replace(':', '.', $slot['start']);
            $endDisplay = str_replace(':', '.', $end);

            $result[$key] = [
                'key' => $key,
                'label' => $slot['label'],
                'start' => $slot['start'],
                'end' => $end,
                'range' => "{$startDisplay}–{$endDisplay}",
                'display' => "{$slot['label']} ({$startDisplay}–{$endDisplay})",
                'order' => $slot['order'],
                'is_past' => $isPastDate || ($isToday && $currentTime >= $end),
            ];
        }

        return $result;
    }

    public static function slotLabel(?string $slotKey, ?CarbonInterface $date = null): string
    {
        if (! $slotKey) {
            return '-';
        }

        $slot = config("waroeng.time_slots.{$slotKey}");
        if (! $slot) {
            return ucfirst($slotKey);
        }

        $isWeekend = $date ? self::isWeekend($date) : false;
        $end = $isWeekend ? $slot['end_weekend'] : $slot['end_weekday'];
        $startDisplay = str_replace(':', '.', $slot['start']);
        $endDisplay = str_replace(':', '.', $end);

        return "{$slot['label']} ({$startDisplay}–{$endDisplay})";
    }

    public static function slotOrder(?string $slotKey): int
    {
        if (! $slotKey) {
            return 99;
        }

        return (int) config("waroeng.time_slots.{$slotKey}.order", 99);
    }

    public static function isSlotPast(string $dateStr, string $slotKey, ?CarbonInterface $now = null): bool
    {
        $date = Carbon::parse($dateStr);
        $slots = self::slotsForDate($date, $now);

        return $slots[$slotKey]['is_past'] ?? true;
    }
}
