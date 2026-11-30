<?php

namespace Sunnysideup\HealthCheckProvider\Checks\Server;

use Sunnysideup\HealthCheckProvider\Checks\HealthCheckItemRunner;

class WhatCronJobsAreRunning extends HealthCheckItemRunner
{
    public function getCalculatedAnswer()
    {
        $data = shell_exec('for user in $(cut -f1 -d: /etc/passwd); do crontab -u $user -l; done');
        $newLines = [];
        foreach (explode("\n", $data) as $line) {
            $line = trim($line);
            if ($line) {
                if (!str_starts_with(trim($line), '#')) {
                    $newLines[] = $line;
                }
            }
        }
        return implode("\n", $newLines);
    }

    protected function nameSpacesRequired(): array
    {
        return [
            'Symbiote\\QueuedJobs',
        ];
    }
}
