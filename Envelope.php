<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger;

use GalacticShrine\Ender\Contracts\Identity\IdentifierInterface;

/** IDs come from the configured Identity provider (GsId in the standard distribution). */
final readonly class Envelope
{
    public function __construct(public IdentifierInterface $Id, public object $Message) {}
}
