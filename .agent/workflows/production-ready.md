---
description: Run a targeted CodeWing production-readiness audit and fix one item safely
---

# Production Readiness Protocol (One Task at a Time)
Before making any edit, follow this strict 4-step loop:
1. **Audit First**: Read the relevant files in our Laravel (`app/`, `routes/`, `resources/`) and Python (`python-ai/`) folders and tell me where this rule applies and whether our app actually needs it.
2. **Targeted Fix Only**: Make the smallest possible change that satisfies the task. Do NOT rewrite unrelated files, and keep HTML, CSS, and JS strictly separated with clear block comments marking the start, end, and purpose of every function and block.
3. **Run & Verify**: Execute the test or verification command (Artisan test, `curl`, or Antigravity Browser check) and show me the exact terminal/browser output proving it works.
4. **Stop for Git Commit**: Wait for me to review and commit before moving to the next item.
