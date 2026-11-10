<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Messenger\Serialization;

use Closure;
use InvalidArgumentException;
use JsonException;

/** Only explicitly registered message types can be serialized or hydrated. */
final class JsonMessageCodec implements MessageCodecInterface
{
    /** @var array<string, array{class: class-string, encode: Closure, decode: Closure}> */
    private array $ByType = [];
    /** @var array<class-string, string> */
    private array $ByClass = [];

    /**
     * @param class-string $MessageClass
     * @param callable(object):array<string,mixed> $Encoder
     * @param callable(array<string,mixed>):object $Decoder
     */
    public function Register(string $Type, string $MessageClass, callable $Encoder, callable $Decoder): void
    {
        if (!preg_match('/^[a-z][a-z0-9._-]*$/D', $Type)) {
            throw new InvalidArgumentException('Invalid message type name.');
        }
        if (!class_exists($MessageClass)) {
            throw new InvalidArgumentException('Message class does not exist.');
        }
        if (isset($this->ByType[$Type]) || isset($this->ByClass[$MessageClass])) {
            throw new InvalidArgumentException('Message codec registration already exists.');
        }
        $this->ByType[$Type] = [
            'class' => $MessageClass,
            'encode' => Closure::fromCallable($Encoder),
            'decode' => Closure::fromCallable($Decoder),
        ];
        $this->ByClass[$MessageClass] = $Type;
    }

    public function Encode(object $Message): array
    {
        $Type = $this->ByClass[$Message::class] ?? null;
        if ($Type === null) {
            throw new InvalidArgumentException('Unregistered message class.');
        }
        $Data = ($this->ByType[$Type]['encode'])($Message);
        if (!is_array($Data)) {
            throw new InvalidArgumentException('Encoder must return an array.');
        }
        try {
            $Payload = json_encode($Data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        } catch (JsonException $Error) {
            throw new InvalidArgumentException('Cannot encode message JSON.', previous: $Error);
        }
        return ['type' => $Type, 'payload' => $Payload];
    }

    public function Decode(string $Type, string $Payload): object
    {
        $Registration = $this->ByType[$Type] ?? null;
        if ($Registration === null) {
            throw new InvalidArgumentException('Unregistered stored message type.');
        }
        try {
            $Data = json_decode($Payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $Error) {
            throw new InvalidArgumentException('Invalid stored message JSON.', previous: $Error);
        }
        if (!is_array($Data)) {
            throw new InvalidArgumentException('Stored message payload must be an object or array.');
        }
        $Message = ($Registration['decode'])($Data);
        if (!is_object($Message) || !$Message instanceof $Registration['class']) {
            throw new InvalidArgumentException('Decoder returned a message of the wrong class.');
        }
        return $Message;
    }
}
