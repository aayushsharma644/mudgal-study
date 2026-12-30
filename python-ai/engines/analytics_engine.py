"""START: analytics_engine.py - Student churn risk prediction, cohort bottleneck detection, and weekly progress digests."""

from __future__ import annotations

from typing import Any

from .gemini_client import DEFAULT_MODEL, build_persona_header, generate_json


# START: predict_churn_risk - Computes student dropout risk deterministically + AI retention recommendations
def predict_churn_risk(
    student_metrics: dict[str, Any],
    preferred_language: str = "English",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Estimate dropout/churn risk from login frequency, quiz scores, and completion drops."""
    logins_7d = int(student_metrics.get("logins_last_7_days", 0))
    avg_quiz_score = float(student_metrics.get("avg_quiz_score", 0))
    completion_drop_pct = float(student_metrics.get("completion_drop_pct", 0))

    risk_points = 0
    if logins_7d <= 1:
        risk_points += 40
    elif logins_7d <= 3:
        risk_points += 20

    if avg_quiz_score < 45:
        risk_points += 35
    elif avg_quiz_score < 65:
        risk_points += 15

    if completion_drop_pct >= 30:
        risk_points += 25
    elif completion_drop_pct >= 15:
        risk_points += 10

    risk_score = min(100, risk_points)
    risk_level = "high" if risk_score >= 65 else ("medium" if risk_score >= 35 else "low")

    persona = build_persona_header(preferred_language, "exam_cram", "intermediate")
    prompt = f"""{persona}

TASK: Suggest concise, empathetic retention actions for a student with:
- Risk Score: {risk_score}/100 ({risk_level})
- Metrics: {student_metrics}

Return JSON strictly with this schema:
{{
  "risk_score": {risk_score},
  "risk_level": "{risk_level}",
  "primary_triggers": ["Trigger 1"],
  "recommended_nudges": ["Actionable nudge 1", "Actionable nudge 2"]
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="LOW")
# END: predict_churn_risk


# START: detect_cohort_bottlenecks - Identifies exact syllabus topics/timestamps with highest failure rates
def detect_cohort_bottlenecks(
    topic_stats: list[dict[str, Any]],
    preferred_language: str = "English",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Rank hardest syllabus topics by failure rate and generate instructor remediation advice."""
    ranked = sorted(
        topic_stats,
        key=lambda row: float(row.get("failure_rate_pct", 0)),
        reverse=True,
    )[:8]

    persona = build_persona_header(preferred_language, "visual_diagrams", "advanced")
    prompt = f"""{persona}

TASK: Analyze these syllabus topic failure rates and identify cohort bottlenecks with practical teaching fixes.

TOPIC STATS (sorted hardest first):
{ranked}

Return JSON strictly with this schema:
{{
  "top_bottlenecks": [
    {{ "topic": "Topic name", "failure_rate_pct": 62.5, "likely_reason": "Why students struggle", "fix": "Recommended teaching intervention" }}
  ],
  "cohort_summary": "Plain-language overview for instructors"
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="MEDIUM")
# END: detect_cohort_bottlenecks


# START: generate_weekly_digest - Generates plain-language weekly progress summaries for students or mentors
def generate_weekly_digest(
    learner_name: str,
    weekly_stats: dict[str, Any],
    audience: str = "student",
    preferred_language: str = "Hinglish",
    custom_api_key: str | None = None,
) -> dict[str, Any]:
    """Produce a clear, motivating weekly progress digest for the learner or mentor."""
    persona = build_persona_header(preferred_language, "real_world_analogies", "intermediate")
    prompt = f"""{persona}

TASK: Write a concise weekly learning digest for {learner_name} (Audience: {audience}).
Weekly stats: {weekly_stats}

Return JSON strictly with this schema:
{{
  "headline": "Short encouraging summary headline",
  "highlights": ["Win 1", "Win 2"],
  "focus_next_week": ["Priority 1", "Priority 2"],
  "digest_text": "Plain-language 4-sentence weekly summary"
}}"""

    return generate_json([prompt], model=DEFAULT_MODEL, custom_api_key=custom_api_key, thinking_level="LOW")
# END: generate_weekly_digest


"""END: analytics_engine.py"""
