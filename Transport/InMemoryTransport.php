<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger\Transport;

use GalacticShrine\Ender\Messenger\Envelope;
use SplQueue;

/** Non-persistent test/development transport, not suitable for distributed services. */
final class InMemoryTransport implements TransportInterface
{
    /** @var SplQueue<Envelope> */
    private SplQueue $Queue;
    /** @var array<string, Envelope> */
    private array $Pending = [];
    /** @var array<string, bool> */
    private array $Seen = [];

    public function __construct() { $this->Queue = new SplQueue(); }

    public function Send(Envelope $Envelope): void
    {
        $Id = $this->Key($Envelope);
        if (isset($this->Seen[$Id])) {
            throw new \LogicException('Duplicate envelope ID: ' . $Id);
        }
        $this->Seen[$Id] = true;
        $this->Queue->enqueue($Envelope);
    }

    public function Receive(): ?Envelope
    {
        if ($this->Queue->isEmpty()) { return null; }
        $Envelope = $this->Queue->dequeue();
        $Id = $this->Key($Envelope);
        if (isset($this->Pending[$Id])) { throw new \LogicException('Duplicate in-flight envelope: ' . $Id); }
        $this->Pending[$Id] = $Envelope;
        return $Envelope;
    }

    public function Acknowledge(Envelope $Envelope): void
    {
        $this->AssertPending($Envelope);
        unset($this->Pending[$this->Key($Envelope)]);
    }

    public function Reject(Envelope $Envelope, bool $Requeue = false): void
    {
        $this->AssertPending($Envelope);
        unset($this->Pending[$this->Key($Envelope)]);
        if ($Requeue) { $this->Queue->enqueue($Envelope); }
    }

    public function Count(): int { return $this->Queue->count(); }

    private function Key(Envelope $Envelope): string
    {
        return $Envelope->Id->GetType() . ':' . $Envelope->Id->ToStorageString();
    }

    private function AssertPending(Envelope $Envelope): void
    {
        $Id = $this->Key($Envelope);
        if (($this->Pending[$Id] ?? null) !== $Envelope) {
            throw new \LogicException('Envelope was not received by this transport.');
        }
    }
}
