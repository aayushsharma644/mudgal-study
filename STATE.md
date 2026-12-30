# STATE.md — Mudgal-Study
- **Completed:** Upgraded Docker runtime in [Dockerfile](file:///h:/Ai%20Teacher/Dockerfile) from `php:8.3-cli` to `php:8.4-cli` to satisfy `composer.lock` packages requiring `php >=8.4.1` (e.g. `symfony/routing v8.2.2`). Previous commit `81c7031` fixed AI Mentor routing.
- **Modified:** `Dockerfile`, `STATE.md`.
- **Next Pending:** Render auto-redeploy after push (or click **Manual Deploy → Deploy latest commit**); also pending UI request to move Classroom Curriculum sidebar to the right side.
- **Ports:** Laravel `http://127.0.0.1:8082` | Python FastAPI `http://127.0.0.1:8001`.
