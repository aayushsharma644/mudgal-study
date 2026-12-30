"""START: assessment_engine.py - Subjective rubric grading, oral viva mock interviewer, and Big-O code submission analyzer."""

from __future__ import annotations

from typing import Any

from .gemini_client import DEFAULT_MODEL, build_persona_header, generate_json


# START: grade_subjective_rubric - Evaluates long-form student answers against an instructor rubric
def grade_subjective_rubric(
    question: str,
    student_answer: str,
    rubric: list[dict[str, Any]],
    max_marks: int = 10,
    preferred_language: str = "English",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Score a long-form subjective answer criterion-by-criterion and highlight missing points."""
    persona = build_persona_header(preferred_language, "exam_cram", "intermediate")
    prompt = f"""{persona}

TASK: Grade the following subjective exam answer strictly against the instructor rubric (Max Marks: {max_marks}).

QUESTION: {question}
RUBRIC: {rubric}
STUDENT ANSWER: {student_answer}

Return JSON strictly with this schema:
{{
  "total_score": 7.5,
  "max_marks": {max_marks},
  "criterion_breakdown": [
    {{ "criterion": "Name", "awarded": 2, "max": 3, "comment": "Why marks were given or deducted" }}
  ],
  "missing_points": ["Key point omitted by student"],
  "improvement_feedback": "Actionable advice to reach full marks"
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="HIGH")
# END: grade_subjective_rubric


# START: run_viva_turn - Conducts one realistic technical viva / mock interview turn and scores depth & clarity
def run_viva_turn(
    topic_title: str,
    conversation_history: list[dict[str, str]],
    student_reply: str,
    preferred_language: str = "English",
    current_level: str = "intermediate",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Evaluate a student's oral viva response and return the examiner's next follow-up question."""
    persona = build_persona_header(preferred_language, "step_by_step_practical", current_level)
    prompt = f"""{persona}

TASK: Act as a fair, probing university/technical viva examiner for "{topic_title}".
Evaluate the student's latest reply, score technical depth and clarity (0–10), and ask the next realistic follow-up question.

HISTORY: {conversation_history}
STUDENT LATEST REPLY: {student_reply}

Return JSON strictly with this schema:
{{
  "technical_depth_score": 8,
  "clarity_score": 7,
  "strengths": ["Strong point"],
  "gaps": ["Gap or inaccuracy"],
  "examiner_feedback": "Brief realistic spoken feedback",
  "next_question": "Next probing viva question"
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="MEDIUM")
# END: run_viva_turn


# START: analyze_code_submission - Evaluates student code for Big-O complexity, edge cases, and debugging hints
def analyze_code_submission(
    language: str,
    problem_statement: str,
    student_code: str,
    preferred_language: str = "English",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Analyze a code submission for correctness, time/space complexity, edge cases, and hints."""
    persona = build_persona_header(preferred_language, "step_by_step_practical", "intermediate")
    prompt = f"""{persona}

TASK: Review this {language} code submission without rewriting the entire answer immediately—give clear debugging hints first.

PROBLEM: {problem_statement}
STUDENT CODE:
```{language}
{student_code}
```

Return JSON strictly with this schema:
{{
  "time_complexity": "O(n log n)",
  "space_complexity": "O(n)",
  "correctness_verdict": "correct | partial | buggy",
  "edge_cases_missed": ["Empty input", "Duplicate values"],
  "debugging_hints": ["Actionable hint 1", "Actionable hint 2"],
  "optimization_tip": "How to improve complexity or clarity"
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="HIGH")
# END: analyze_code_submission


"""END: assessment_engine.py"""
