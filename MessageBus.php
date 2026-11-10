<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger;

/** Synchronous in-process message handlers; no broker or delivery guarantees. */
final class MessageBus
{
    /** @var array<string, list<\Closure>> */
    private array $Handlers = [];

    public function Register(string $MessageType, callable $Handler): void
    {
        if ($MessageType === '') { throw new \InvalidArgumentException('Message type cannot be empty.'); }
        $this->Handlers[$MessageType][] = \Closure::fromCallable($Handler);
    }

    /** @return int Number of invoked handlers. */
    public function Dispatch(object $Message): int
    {
        $Count = 0;
        foreach ($this->Handlers as $Type => $Handlers) {
            if (!is_a($Message, $Type)) { continue; }
            foreach ($Handlers as $Handler) { $Handler($Message); ++$Count; }
        }
        return $Count;
    }
}
