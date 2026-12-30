"""START: course_builder_engine.py - Reverse-engineers exams from PDFs, builds difficulty-tagged question banks, and generates visual Mermaid lessons."""

from __future__ import annotations

from typing import Any

from .gemini_client import (
    DEFAULT_MODEL,
    build_persona_header,
    extract_pdf_text,
    generate_json,
    load_pdf_part,
    sanitize_mermaid,
)


# START: reverse_engineer_exam - Cross-references Syllabus PDF + Last Year Question Paper PDF for weightage and priorities
def reverse_engineer_exam(
    exam_title: str,
    syllabus_pdf_path: str | None = None,
    past_paper_pdf_path: str | None = None,
    preferred_language: str = "Hinglish",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Cross-reference syllabus and past paper PDFs to output unit weightages, priorities, question styles, and missing topics."""
    persona = build_persona_header(preferred_language, "exam_cram", current_level)
    prompt = f"""{persona}

TASK: Reverse-engineer the exam "{exam_title}" from the attached Syllabus PDF and/or Past Year Question Paper PDF.
1. Estimate unit-wise marks weightage percentages (summing to 100).
2. Assign each syllabus unit/topic a priority strictly from: "High", "Medium", "Low".
3. Identify recurring question styles and any topics that appeared in the past paper but are missing/under-emphasized in the syllabus.

Return JSON strictly with this schema:
{{
  "exam_title": "{exam_title}",
  "unit_weightages": [
    {{ "unit": "Unit name", "weightage_percent": 25, "priority": "High", "topics": ["Topic 1", "Topic 2"] }}
  ],
  "question_styles": [
    {{ "style": "MCQ / Numerical / Short Answer", "share_percent": 40, "prep_tip": "Actionable tip" }}
  ],
  "missing_or_surprise_topics": ["Topic seen in past paper but weakly covered in syllabus"],
  "study_strategy": "Concise scoring strategy"
}}"""

    parts: list[Any] = [prompt]
    for label, path in [("SYLLABUS PDF", syllabus_pdf_path), ("PAST PAPER PDF", past_paper_pdf_path)]:
        if not path:
            continue
        parts.append(f"Document: {label}")
        try:
            parts.append(load_pdf_part(path))
        except Exception:
            parts.append(extract_pdf_text(path, max_chars=50_000))

    return generate_json(parts, model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="HIGH")
# END: reverse_engineer_exam


# START: generate_question_bank - Builds difficulty-tagged MCQs and numericals matching past paper patterns
def generate_question_bank(
    course_title: str,
    topic_title: str,
    count: int = 6,
    pattern_notes: str = "",
    preferred_language: str = "Hinglish",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Generate a balanced bank of easy, medium, and hard MCQs/numericals for a topic."""
    persona = build_persona_header(preferred_language, "exam_cram", current_level)
    prompt = f"""{persona}

TASK: Generate {max(1, min(count, 20))} practice questions for "{course_title}" — Topic: "{topic_title}".
Mix difficulty levels ("easy", "medium", "hard") and include both MCQs and numericals where appropriate.
Past paper style notes: {pattern_notes or 'Standard competitive/university exam format'}

Return JSON strictly with this schema:
{{
  "topic": "{topic_title}",
  "questions": [
    {{
      "type": "mcq | numerical",
      "difficulty": "easy | medium | hard",
      "question": "Clear question text",
      "options": {{"A": "...", "B": "...", "C": "...", "D": "..."}},
      "correct_answer": "A",
      "solution_steps": "Concise step-by-step explanation"
    }}
  ]
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="HIGH")
# END: generate_question_bank


# START: generate_visual_lesson - Outputs step-by-step lesson Markdown, valid Mermaid diagram, and prerequisite tags
def generate_visual_lesson(
    course_title: str,
    unit_name: str,
    topic_title: str,
    preferred_language: str = "Hinglish",
    learning_style: str = "visual_diagrams",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Create a complete visual lesson with Markdown notes, Mermaid flowchart/mindmap, and prerequisite tags."""
    persona = build_persona_header(preferred_language, learning_style, current_level)
    prompt = f"""{persona}

TASK: Teach "{topic_title}" inside "{course_title}" ({unit_name}).
Provide:
1. Clean structured Markdown explanation tailored to "{learning_style}" in {preferred_language} (keeping technical terms in English).
2. Valid Mermaid.js diagram using ONLY `graph TD` or `mindmap` syntax (alphanumeric node IDs, quote labels with punctuation).
3. A short list of prerequisite concept tags students should know first.

Return JSON strictly with this schema:
{{
  "lesson_markdown": "## {topic_title}\\n\\nStructured explanation...",
  "mermaid_diagram": "graph TD\\n    A[\\"Core Concept\\"] --> B[\\"Key Mechanism\\"]",
  "prerequisites": ["Prerequisite 1", "Prerequisite 2"],
  "exam_trap": "One common mistake students make"
}}"""

    payload = generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="MEDIUM")
    payload["mermaid_diagram"] = sanitize_mermaid(str(payload.get("mermaid_diagram", "")))
    return payload
# END: generate_visual_lesson


"""END: course_builder_engine.py"""
