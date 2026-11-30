<?php

namespace Sunnysideup\HealthCheckProvider\Checks\Database;

use Exception;


use SilverStripe\Dev\Command\DbBuild;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Output\BufferedOutput;
use Sunnysideup\HealthCheckProvider\Checks\HealthCheckItemRunner;

class DevBuild extends HealthCheckItemRunner
{
    private static $include_dev_build = false;

    public function getCalculatedAnswer(): string
    {
        if ($this->Config()->get('include_dev_build')) {
            $db = DbBuild::create();
            $output = PolyOutput::create(PolyOutput::FORMAT_ANSI, PolyOutput::VERBOSITY_NORMAL, false, new BufferedOutput());
            $start = microtime(true);
            $answer = '';
            try {
                $db->doBuild($output, false, false);
                $end = microtime(true) - $start;

                $answer = sprintf(
                    'Completed in %s seconds',
                    round($end, 2)
                );
            } catch (Exception $exception) {
                $answer = 'Error retrieving data: ' . $exception->getMessage();
            }

            return $answer;
        }
        return '
                Feature not enabled on host.
                Please set DevBuild::$include_dev_build = true in yml config files.
            ';
    }
}
