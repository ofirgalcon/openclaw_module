<?php

use munkireport\processors\Processor;

class Openclaw_processor extends Processor
{
    /** Keys emitted by scripts/openclaw.txt (never accept serial_number from payload). */
    private const ALLOWED_KEYS = [
        'summary',
        'platform',
        'app',
        'cli',
        'cli_version',
        'state_dir',
        'config',
        'gateway_service',
        'gateway_port',
        'docker_container',
        'docker_image',
    ];

    public function run($data)
    {
        $modelData = ['serial_number' => $this->serial_number];

        $sep = ' = ';
        foreach (explode(PHP_EOL, $data) as $line) {
            if (! $line) {
                continue;
            }
            $parts = explode($sep, $line, 2);
            $key = isset($parts[0]) ? trim($parts[0]) : '';
            $val = isset($parts[1]) ? trim($parts[1]) : '';
            if ($key === '' || ! in_array($key, self::ALLOWED_KEYS, true)) {
                continue;
            }
            if ($key === 'summary') {
                $modelData[$key] = in_array($val, ['0', '1'], true) ? (int) $val : null;
            } else {
                $modelData[$key] = $val;
            }
        }

        Openclaw_model::updateOrCreate(
            ['serial_number' => $this->serial_number],
            $modelData
        );

        return $this;
    }
}
