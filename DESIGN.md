# DESIGN.md — Mudgal-Study (Option A: Quizlet Soft Periwinkle & Royal Indigo)

## 1. Color System (Option A — Locked)
| Token | Hex | Purpose |
| :--- | :--- | :--- |
| `--ed-surface` | `#F6F7FB` | Soft periwinkle canvas background |
| `--ed-white` | `#FFFFFF` | Elevated cards, modals, inputs |
| `--ed-surface-alt` | `#EDF0F7` | Segmented pills, subtle table headers |
| `--ed-border` | `#E2E7F0` | Hairline `1px` card & nav borders |
| `--ed-ink` | `#2E3856` | Deep navy-slate primary ink (never `#000000`) |
| `--ed-ink-soft` | `#586380` | Body & secondary text |
| `--ed-ink-muted` | `#7A849E` | Captions, metadata |
| `--ed-brand` | `#4255FF` | Royal Indigo primary CTA, active rings |
| `--ed-brand-hover` | `#3444D9` | Hover state for primary CTA |
| `--ed-brand-soft` | `#EEF0FF` | Soft indigo tint for pills & icon badges |
| `--ed-success` | `#10B981` | Mastery, verified citations, quiz correct |
| `--ed-gold` | `#D97706` | `PYQ` & `High Priority` exam tags |

## 2. Typography & Icons
- **Display / Headings:** `Plus Jakarta Sans` (`700`–`800`, `-0.025em` tracking)
- **Body / UI:** `Inter` (`400`–`600`)
- **Citations / Codes:** `JetBrains Mono` (`500`)
- **Icons:** Lucide-style crisp inline SVGs (`stroke-width="2"`, round caps/joins)

## 3. Page-by-Page Design Archetypes (Distinct Skeletons, Same Brand)
| Page | Archetype | Key Pattern |
| :--- | :--- | :--- |
| `/` Homepage | **Quizlet** | Centered *"What are you studying today?"* search hero + fanned study cards (Flashcards, Audio, Quiz) |
| `/login`, `/register`, `/forgot-password` | **Linear + Supabase** | Distraction-free `100vh` `380px` form column + stacked pill OAuth buttons |
| `/dashboard` | **NotebookLM + Notion Home** | Collapsible left sidebar + Continue Studying banner + notebook grid |
| `/study/{course}` | **Google NotebookLM** | Full-height 3-Pane Studio (`Sources` \| `Chat/Lesson` \| `Studio`) |
| `/explore` | **GitHub Explore** | Single-row filter bar + repo-style notebook cards + `Fork` |
| `/exams/{slug}` | **Khan Academy** | Slim exam banner + expandable Subject Accordion + PYQ tags |
| `/tracks/{slug}` | **Coursera** | 65/35 split — ordered unit roadmap left + sticky CTA card right |
| `/pricing` | **Notion Pricing** | 2-column Free vs Pro comparison matrix (INR/USD toggle) |
| `/billing/*` | **Stripe** | Minimalist Order Receipt slip + hairline transaction ledger |
| `/teacher` | **Educator Studio** | Clean KPI strip + published notebooks + student fork counts |
| `/admin/*` | **Vercel / Linear Ops** | Hairline ops tables + pill sub-tabs + 1-click role toggles |
| `/legal/*` | **Stripe Docs** | Calm centered single reading column (`max-w-3xl`) |

## 4. Strict Guardrails
- Zero inline `<style>` or `<script>` tags inside Blade files.
- Tailwind v4 (`tailwindcss: 4.3.5` via `@tailwindcss/vite`) syntax.
- No pure `#000000`, no generic SaaS jargon, no fake testimonials or fabricated metrics.
- Full-pill (`9999px`) CTAs with tactile depth; `@media (prefers-reduced-motion: reduce)` respected.
