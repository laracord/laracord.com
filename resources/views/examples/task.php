<?php

namespace App\Tasks;

use Laracord\Tasks\Task;

class ReminderTask extends Task
{
    /**
     * The task interval.
     */
    protected int $interval = 3600;

    /**
     * Determine if the task handler should execute during boot.
     */
    protected bool $eager = false;

    /**
     * Handle the task.
     */
    public function handle(): void
    {
        $this
            ->message('Do not forget to drink some water!')
            ->send('123456789012345678');
    }
}
