# openclaw_module
An OpenClaw detection module for munkireport based on https://github.com/knostic/openclaw-detect

> v. 1.0.0
> March 11, 2026 
> Alex Narvey / Precursor.ca
>
> ![OpenClaw Module Report](OpenClaw_Report.png)

Detects and reports on OpenClaw instances.

## Table Schema

* summary - BOOLEAN - Whether OpenClaw is present
* platform - TEXT - Platform (always Darwin for Macs)
* app - TEXT - App path (`/Applications/OpenClaw.app`)
* cli - TEXT - CLI binary name (`openclaw`)
* cli_version - TEXT - CLI version
* state_dir - TEXT - State directory (`~/.openclaw`)
* config - TEXT - Config path (`~/.openclaw/openclaw.json`)
* gateway_service - TEXT - Gateway service (launchd/systemd/schtasks)
* gateway_port - TEXT - Gateway port (default 18789)
* docker_container - TEXT - Docker container name, if any
* docker_image - TEXT - Docker image name, if any

## Updates

* March 11, 2026 Version 1.0.0  Made a module based on the detector from https://github.com/knostic/openclaw-detect

## Contributors
* Alex Narvey

—
Alex Narvey
