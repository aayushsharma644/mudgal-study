# STATE.md — Mudgal-Study
- **Completed:** Added **Recommended Textbooks & Exact Chapters** (`Course::recommended_books` accessor, zero migration) on both **`/courses/{id}`** (visible before enrolling) and **`/courses/{id}/learn` → `PDF & Books` tab** (covers CSME 101A–104A, DBMS, and GATE OS). `php -l` clean & views cleared.
- **Modified:** `app/Models/Course.php`, `resources/views/courses/show.blade.php`, `resources/views/courses/learn.blade.php`, `STATE.md`.
- **Next Pending:** Hard-refresh `/courses/4` & `/courses/4/learn` (`PDF & Books` tab); redeploy latest `main` on Render.com.
- **Ports:** Laravel `http://127.0.0.1:8082` | Python FastAPI `http://127.0.0.1:8001`.
