# STATE.md — Mudgal-Study
- **Completed:** Fixed **AI Mentor (`/mentor`)** routing separation bug: official courses now route strictly to Classroom (`courses.learn`) and private notebooks route strictly to AI Studio (`study.show`) with clear `Course` vs `Private Notebook` labels in [MentorEngine.php](file:///h:/Ai%20Teacher/app/Services/MentorEngine.php) and [index.blade.php](file:///h:/Ai%20Teacher/resources/views/mentor/index.blade.php). Verified live `MentorEngine::buildFor()` snapshot (`60m/day`, `24` topics, `12 days left`). `php -l` clean & views cleared.
- **Modified:** `app/Services/MentorEngine.php`, `resources/views/mentor/index.blade.php`, `STATE.md`.
- **Next Pending:** Redeploy latest `main` on Render.com (confirm `APP_URL` matches live Render URL).
- **Ports:** Laravel `http://127.0.0.1:8082` | Python FastAPI `http://127.0.0.1:8001`.
