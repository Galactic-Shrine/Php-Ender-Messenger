<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger\Serialization;

interface MessageCodecInterface
{
    /** @return array{type: string, payload: string} */
    public function Encode(object $Message): array;

    public function Decode(string $Type, string $Payload): object;
}
