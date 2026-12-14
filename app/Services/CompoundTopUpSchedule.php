<?php

namespace App\Services;

use Carbon\Carbon;

class CompoundTopUpSchedule
{
    public static function firstDueDate(Carbon $start, string $frequency): Carbon
    {
        return self::nextDueDate($start, $frequency);
    }

    public static function nextDueDate(Carbon $dueDate, string $frequency): Carbon
    {
        $next = $dueDate->copy()->startOfDay();

        switch ($frequency) {
            case 'daily':
                return $next->addDay();
            case 'weekly':
                return $next->addWeek();
            case 'monthly':
            default:
                return $next->addMonthNoOverflow();
        }
    }

    public static function frequencyLabel(string $frequency): string
    {
        return [
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
        ][$frequency] ?? 'Monthly';
    }
}
