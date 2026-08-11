<?php

namespace Waveforms\Fans;

use Fabricate\NutsAndBolts\ServiceProvider;
use Waveforms\Core\MagicAliases\Actuator;

class FansServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (config('waveforms.fan.enabled', false)) {
            Actuator::addActuator('fan', Fan::class);
        }
    }
}
