<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Openclaw_model::class, function (Faker\Generator $faker) {
    $installed = $faker->boolean(40);

    return [
        'summary' => $installed,
        'platform' => $installed ? 'darwin-arm64' : null,
        'app' => $installed ? '/Applications/OpenClaw.app' : null,
        'cli' => $installed ? '/usr/local/bin/openclaw' : null,
        'cli_version' => $installed ? $faker->numerify('#.#.#') : null,
        'state_dir' => $installed ? '/Users/demo/.openclaw' : null,
        'config' => $installed ? '/Users/demo/.openclaw/config.json' : null,
        'gateway_service' => $installed ? ($faker->boolean(70) ? 'running' : 'stopped') : null,
        'gateway_port' => $installed ? (string) $faker->randomElement([18789, 18790, 8080]) : null,
        'docker_container' => $installed && $faker->boolean(30) ? 'openclaw-gateway' : null,
        'docker_image' => $installed && $faker->boolean(30) ? 'openclaw/gateway:latest' : null,
    ];
});
