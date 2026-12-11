<?php

namespace Nanovision\LaravelWebCron;

use Illuminate\Console\Application;
use Illuminate\Console\Scheduling\Schedule;

final class FilteredSchedule extends Schedule
{
    public function __construct(Schedule $original, string $filter)
    {
        $this->schedulingMutex = $original->schedulingMutex;
        $artisanPrefix = Application::formatCommandString('');

        foreach ($original->events as $event) {
            if (! is_string($event->command) || ! str_starts_with($event->command, $artisanPrefix)
                || stripos($event->command, $filter) === false) {
                continue;
            }

            $this->events[] = (clone $event)
                ->createMutexNameUsing($event->mutexName())
                ->cron('* * * * *');
        }
    }
}
