<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger;

use GalacticShrine\Ender\Contracts\Identity\IdentifierFactoryInterface;

final readonly class EnvelopeFactory
{
    public function __construct(private IdentifierFactoryInterface $Ids) {}

    public function Wrap(object $Message): Envelope
    {
        return new Envelope($this->Ids->Generate(), $Message);
    }
}
