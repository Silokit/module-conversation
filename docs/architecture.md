# Conversation: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.2.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-conversation
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-conversation ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Threads, messages, participants and thread state.

**Does not own:**

- Authorizing access on its own (Policy decides)
- Long-term memory (`module-memory`)
- Sending outbound messages through provider SDKs (`module-communications`)

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
