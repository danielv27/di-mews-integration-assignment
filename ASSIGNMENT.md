# Drop.in - Take-Home Assignment

**Founding Full-Stack Engineer (Laravel)**

---

## Context

Drop.in is building the full-stack AI agent that runs your hotel front desk. This is made possible by our deep and extensive integrations with Property Management Systems (PMS), the main reservation system and source of truth for the hotel.

One of the most critical operations we automate is the **guest check-in**. It might sound simple, but in practice it's a multi-step process with real business logic: validating reservation status, verifying room readiness, and, as hotels grow more complex, enforcing rules around open balances, early check-in eligibility, and time-based restrictions. This logic will only grow as we onboard more hotels with different configurations and policies.

In this assignment, we have a single PMS integration — a legacy provider — with no abstraction layer. The integration works, but it's wired directly into our application code. We're about to onboard **Mews** as our second PMS provider, with more providers planned in the coming months.

Your task is to introduce the architecture needed to support multiple PMS providers, and implement the Mews integration for the check-in flow.

> **A note on the starter code:** This project is a simplified exercise — it doesn't represent Drop.in's actual codebase. It is however a realistic example of the kind of PMS integrations you'll be building and working on. We've intentionally kept the scope narrow so you can focus on design and implementation.

---

## What you're given

A minimal Laravel project containing:

- A **`Hotel`** model with a `pms_provider` column (`"legacy"` or `"mews"`). You can use `Hotel::current()` to retrieve the active hotel/tenant (in this project it simply resolves the first Hotel in the database)
- A **`Reservation`** model with basic fields
- A **`LegacyPmsApi`** class with methods for fetching reservations, getting room details, and checking in a guest — all returning mocked/hardcoded data
- A **check-in controller** that calls `(new LegacyPmsApi())->...` directly, and throws an exception if check-in validation fails
- An existing test suite that asserts the current Legacy behavior works
- A stubbed version of the Mews PMS for the required endpoints, to prevent any integration/external issues during this assignment.
- Database seeders with sample data, the Mews stub is based on the seeded reservations.

> **See [`README.md`](README.md)** for full setup instructions, how to run tests, and details on how the Mews API is stubbed.

---

## What you need to do

1. **Introduce the architecture** needed to support multiple PMS providers cleanly
2. **Implement the Mews provider** for the check-in flow described below
3. **The correct provider should resolve** based on the hotel's `pms_provider` configuration
4. Make sure the **existing Legacy integration still works**, don't break what's there. Feel free to clean it up (but this is not required).

### The check-in flow

The assignment focuses on a single endpoint: **checking in a guest**. But a check-in isn't just a single API call — it's one of the most business-logic-heavy operations in our platform, requiring validation against the PMS before it can proceed safely.

When a check-in is requested, the system should:

1. **Retrieve the reservation** from the PMS and verify its status is `Reserved` (not already checked in, cancelled, or checked out)
2. **Retrieve the assigned room** from the PMS and verify its status is `Inspected` (cleaned and ready for the guest)
3. **Only then**, execute the check-in via the PMS

If either validation fails, the check-in should not proceed and the response should clearly indicate why.

Keep in mind that these are just the first two validation rules. In production, check-in logic will need to handle things like: guests with an open balance, early check-in eligibility, and time-based restrictions depending on the hotel's configuration. Your architecture should make it straightforward to add these kinds of rules over time.

We care as much about *how you structure this* as whether it works. Show us how you'd set it up so adding provider three and four is fast.

---

## Mews API Reference

The Mews provider responses are **stubbed in the starter project** - you don't need to hit the real API. The stubs return realistic data shapes based on the Mews Connector API.

However, we recommend using the documentation to understand how Mews structures its data and to model your implementation accordingly:

**Documentation:** [https://docs.mews.com/connector-api](https://docs.mews.com/connector-api)

**Relevant operations:**

- `reservations/getAll/2023-06-06` — fetch reservation details and status
- `resources/getAll` — fetch room/resource details and state
- `reservations/start` — check in a guest (marks reservation as "Started")

---

## Guidelines

- **Time expectation: 3–4 hours.** Don't over-polish, we'd rather see good decisions than perfect code. If you run out of time, leave a note explaining what you'd do next. **Partial submissions with clear notes are welcome** — we'd rather see a thoughtful incomplete solution than a rushed complete one.
- **No frontend required.** API endpoints (or even just services + tests) are fine.
- **Tests are appreciated** but focus on the ones that matter most to you — we're not counting coverage percentage.
- **Commit history matters.** We'd like to see how you work, not just the end result. Commit as you go.
- **Include a short README** explaining your approach, any decisions or trade-offs you made, and what you'd improve with more time.

---

## What we'll do with this

We'll review your code together in a live session. We'll walk through your decisions, discuss trade-offs, and extend the design with some "what if" scenarios. Think of the take-home as a conversation starter, not a final exam.

---

## Submission

Push your solution to a private GitHub repo and invite **nielsb02** as a collaborator. Or zip it up and send it to **info@teamdropin.com**.

If you have any questions about the assignment, reach out — we're happy to clarify.
