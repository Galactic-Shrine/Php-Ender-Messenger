# Ender Messenger

Defines `Envelope`, `EnvelopeFactory`, in-process `MessageBus` and the `TransportInterface`. `InMemoryTransport` is transient and intended for unit tests or development.

`Serialization/JsonMessageCodec` only accepts explicit type registrations (message class => stable type string), with application-supplied encode/decode callbacks. It does not execute `unserialize` on stored payloads. A separate `ender/messenger-sqlite` bridge offers optional persistence for a single host.
