"""START: tutor_rag_engine.py - Core tutoring engines: RAG PDF doubt solver, multimodal Vision solver, SM-2 flashcards, and adaptive study scheduling."""

from __future__ import annotations

import base64
import io
from typing import Any

from google.genai import types
from PIL import Image

from .gemini_client import (
    DEFAULT_MODEL,
    build_persona_header,
    extract_pdf_text,
    generate_json,
    load_pdf_part,
)


# START: ground_and_answer_rag - Answers student doubts strictly grounded in uploaded syllabus/notes PDFs with Socratic hints
def ground_and_answer_rag(
    question: str,
    pdf_paths: list[str] | None = None,
    preferred_language: str = "Hinglish",
    learning_style: str = "visual_diagrams",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Read uploaded PDFs via Gemini Part/text API and answer doubts using Socratic guidance."""
    persona = build_persona_header(preferred_language, learning_style, current_level)
    prompt = f"""{persona}

TASK: Answer the student's question grounded strictly in the provided syllabus/notes PDF(s).
Use a Socratic style: give a concise guiding hint first, then the structured explanation, and end with one quick self-check question.
Keep technical terms in English.

STUDENT QUESTION: {question}

Return JSON strictly with this schema:
{{
  "socratic_hint": "Short guiding clue before revealing the answer",
  "answer_markdown": "Clear grounded answer referencing relevant units/pages",
  "citations": ["Unit / Page reference"],
  "follow_up_question": "One quick check question to confirm understanding"
}}"""

    parts: list[Any] = [prompt]
    for path in pdf_paths or []:
        try:
            parts.append(load_pdf_part(path))
        except Exception:
            excerpt = extract_pdf_text(path, max_chars=40_000)
            parts.append(f"Document Excerpt ({path}):\n{excerpt}")

    return generate_json(parts, model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="MEDIUM")
# END: ground_and_answer_rag


# START: solve_multimodal_doubt - Solves handwritten notes, circuit diagrams, or textbook photos using Gemini Vision
def solve_multimodal_doubt(
    image_base64: str,
    prompt_hint: str = "Solve this step by step",
    preferred_language: str = "Hinglish",
    learning_style: str = "step_by_step_practical",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Decode a base64 image with Pillow and solve it step-by-step using Gemini 2.5 Flash Vision."""
    raw_b64 = image_base64.split(",")[-1].strip()
    image_bytes = base64.b64decode(raw_b64)

    # Validate and normalize image via Pillow
    with Image.open(io.BytesIO(image_bytes)) as img:
        normalized = img.convert("RGB")
        buf = io.BytesIO()
        normalized.save(buf, format="JPEG", quality=88)
        jpeg_bytes = buf.getvalue()

    persona = build_persona_header(preferred_language, learning_style, current_level)
    prompt = f"""{persona}

TASK: Carefully inspect the attached handwritten note, circuit diagram, equation, or textbook photo.
Solve the problem step-by-step in {preferred_language} (keeping technical terms, units, and formulas in English).
Student note: {prompt_hint}

Return JSON strictly with this schema:
{{
  "detected_problem": "Exact transcription or summary of what is shown in the image",
  "steps": ["Step 1 ...", "Step 2 ..."],
  "final_answer": "Crisp final result or takeaway",
  "common_mistake_tip": "One exam trap to watch out for"
}}"""

    parts: list[Any] = [
        prompt,
        types.Part.from_bytes(data=jpeg_bytes, mime_type="image/jpeg"),
    ]
    return generate_json(parts, model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="HIGH")
# END: solve_multimodal_doubt


# START: generate_sm2_flashcards - Extracts weak concepts into structured SM-2 spaced-repetition flashcards
def generate_sm2_flashcards(
    topic_title: str,
    weak_concepts: list[str],
    count: int = 6,
    preferred_language: str = "Hinglish",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Generate SM-2 ready flashcard JSON items targeting the learner's weakest concepts."""
    persona = build_persona_header(preferred_language, "exam_cram", current_level)
    concepts_str = ", ".join(weak_concepts) if weak_concepts else topic_title
    prompt = f"""{persona}

TASK: Create {max(1, min(count, 20))} high-yield spaced-repetition flashcards for:
- Topic: {topic_title}
- Weak concepts to focus on: {concepts_str}

Return JSON strictly with this schema:
{{
  "topic": "{topic_title}",
  "flashcards": [
    {{
      "front": "Concise question or recall cue",
      "back": "Sharp answer with key English technical keyword",
      "hint": "Optional memory hook",
      "difficulty": "easy | medium | hard",
      "initial_interval_days": 1,
      "ease_factor": 2.5
    }}
  ]
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="LOW")
# END: generate_sm2_flashcards


# START: build_adaptive_schedule - Creates or rebalances a daily study plan up to the target exam date
def build_adaptive_schedule(
    exam_title: str,
    exam_date: str,
    daily_minutes: int,
    topics: list[dict[str, Any]],
    preferred_language: str = "Hinglish",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Build a prioritized day-by-day study and revision schedule up to the target exam date."""
    persona = build_persona_header(preferred_language, "exam_cram", "intermediate")
    prompt = f"""{persona}

TASK: Build a realistic adaptive daily study plan for "{exam_title}" before {exam_date}.
Daily study budget: {daily_minutes} minutes/day.
Prioritize High-priority and pending/in_progress topics first, and reserve final slots for mock tests and revision.

TOPICS JSON:
{topics}

Return JSON strictly with this schema:
{{
  "exam_title": "{exam_title}",
  "target_date": "{exam_date}",
  "strategy_summary": "Concise pacing strategy",
  "daily_plan": [
    {{
      "day": 1,
      "focus_topic": "Topic title",
      "minutes": {daily_minutes},
      "task_type": "learn | practice | revise | mock",
      "checklist": ["Action 1", "Action 2"]
    }}
  ]
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="MEDIUM")
# END: build_adaptive_schedule


"""END: tutor_rag_engine.py"""
