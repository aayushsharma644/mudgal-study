# STATE.md — Mudgal-Study
- **Completed:** Grouped **`Courses`** (`/explore?goal_type=...`) into clean **horizontal rows**: **University Exams** (`UG: B.Tech / B.Sc / BCA` | `PG: M.Tech / M.E. CSME 101A–104A / MCA / M.Sc`), **Government & Competitive Exams** (`PG Entrance: GATE / CUET PG / NIMCET / UGC NET` | `Central Govt CS/IT: ISRO / NIC / DRDO / BARC / RRB JE / IBPS SO` | `State Govt CS/IT: RPSC / RSMSSB / UPPSC / BPSC`), and **Professional Courses** (`Software Dev` | `AI, Data & Cloud` | `Security & Core`). `php -l` clean, `npm run build` exit 0.
- **Modified:** `resources/views/courses/explore.blade.php`, `STATE.md`.
- **Next Pending:** Hard-refresh `/explore?goal_type=university_exam`, then deploy latest `main` on Render.com.
- **Ports:** Laravel `http://127.0.0.1:8082` | Python FastAPI `http://127.0.0.1:8001`.
