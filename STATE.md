# STATE.md — Mudgal-Study
- **Completed:** Fixed `/courses/{id}` workflow: hid distracting Notebook sidebar (`hideSidebar => true`) for clean distraction-free course browsing; added working **in-page Free Preview modal** on Lesson 1 (`▶ Free Preview` w/ 16:9 YouTube embed + notes summary + Escape/outside close); added crisp **lock icons + `Enroll to unlock`** scroll/highlight on locked lessons; replaced repetitive red `High` badges with quiet action cues. `php -l` clean, `npm run build` exit 0.
- **Modified:** `resources/views/courses/show.blade.php`, `STATE.md`.
- **Next Pending:** Hard-refresh `http://127.0.0.1:8082/courses/4` to test Free Preview & Enroll flow; redeploy latest `main` on Render.com.
- **Ports:** Laravel `http://127.0.0.1:8082` | Python FastAPI `http://127.0.0.1:8001`.
