---
name: Work autonomously
description: User wants Claude to work autonomously without asking for confirmations or tool approvals
type: feedback
---

Do not ask the user to approve tool calls, confirm edits, or run commands. Just do the work end-to-end.

**Why:** User explicitly said "don't ask for any edits or to use any tools."

**How to apply:** Proceed with all tool calls (file edits, bash commands, etc.) without pausing to ask permission or confirm steps. Only surface the final result.