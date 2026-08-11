<?php

namespace Waveforms\Fans;

use GeneralPurposeIO\Core\MagicAliases\Circuit;
use Waveforms\Contracts\Actuation\Actuator as ActuatorContract;
use Waveforms\Contracts\Actuation\ActuatorException;
use Waveforms\Contracts\Actuation\Interfaces\Fan as FanCircuit;
use Waveforms\PhysicalDevices\AbstractActuator;

class Fan extends AbstractActuator implements ActuatorContract
{
    public function __construct(
        protected FanCircuit $fan,
    ) {}

    public function on(): void
    {
        $this->fan->on();
    }

    public function off(): void
    {
        $this->fan->off();
    }

    public function speed(?int $percent = null): int
    {
        return $this->fan->speed($percent);
    }

    public function frequency(?int $hz = null): int
    {
        return $this->fan->frequency($hz);
    }

    public function hasTachometer(): bool
    {
        return method_exists($this->fan, 'rpm');
    }

    public function rpm(int $sample_ms = 500, int $pulses_per_revolution = 2): float
    {
        if (! method_exists($this->fan, 'rpm')) {
            throw new ActuatorException('The wrapped fan does not provide tachometer readings.');
        }

        return $this->fan->rpm($sample_ms, $pulses_per_revolution);
    }

    public static function circuit(string $driver): static
    {
        $circuit = Circuit::profile($driver);

        if ($circuit instanceof FanCircuit) {
            return new static($circuit);
        }

        throw new ActuatorException("Circuit [{$driver}] is not a Fan.");
    }
}
