<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger\Transport;

use GalacticShrine\Ender\Messenger\Envelope;

interface TransportInterface
{
    public function Send(Envelope $Envelope): void;
    public function Receive(): ?Envelope;
    public function Acknowledge(Envelope $Envelope): void;
    public function Reject(Envelope $Envelope, bool $Requeue = false): void;
}
