# silokit/module-conversation: Conversation

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `conversation` (`$kit->extension('conversation')`) |
| **Composer** | `silokit/module-conversation` |
| **Platform** | Application Platform |
| **Scheduled** | Application Platform milestone ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-conversation`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.2; this module approved by the BDFL on 3 Dec 2026 ([D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37)) |

## 1. Purpose

Manage conversation threads, messages, participants and conversation lifecycle, so support chats, buyer–seller messages and agent conversations share one model.

## 2. What this module must achieve

- Conversation and message records
- Participant and channel association
- Conversation state and retention policy integration
- Message ordering and idempotent ingestion
- Conversation events and retrieval contracts

## 3. Scope and ownership

Threads, messages, participants and thread state.

## 4. Non-responsibilities

- Authorizing access on its own (Policy decides)
- Long-term memory (`module-memory`)
- Sending outbound messages through provider SDKs (`module-communications`)

## 5. Consumers

`module-agent`, `module-context`, `module-memory`, support and dispute flows in `module-launch`, the Admin. Applications never import this module's classes: they reach it through Core
(`$kit->extension('conversation')`), and `silokit module install conversation` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- Inbound message contract from `module-channels`
- Core Policy and Audit

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `conversation.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `ConversationExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `conversation.message_added`, `conversation.closed`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Participants see only threads Policy allows. Messages are private, Silo-scoped and never cached in a shared cache.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Threads and messages in the Silo database; retention and deletion follow the Silo’s policy. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Ordering under concurrent ingestion; idempotent ingestion; cross-Silo and non-participant reads denied.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Conversation/ConversationExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §8.2.
2. Draft thread, message and participant schemas
3. Write the ordering and idempotency rules as contract tests
4. Implement storage through Core repositories
5. Add Silo-isolation and Policy tests before any feature code.
6. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Retention defaults per Silo
- Whether agents are participants or a separate role
- Every interface below is proposed until it is approved in `Silokit/contracts`.
