"""START: main.py - FastAPI gateway exposing modular Google GenAI engines for the Mudgal-Study Laravel app."""

from __future__ import annotations

import io
import os
from typing import Any, Literal

from fastapi import FastAPI, File, HTTPException, Request, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
from pydantic import BaseModel, Field
from pypdf import PdfReader

from engines import (
    analytics_engine,
    assessment_engine,
    course_builder_engine,
    tutor_rag_engine,
)

# START: FastAPI Application Initialization
app = FastAPI(
    title="Mudgal-Study Python AI Microservice",
    version="1.0.0",
    description="Modular Google GenAI SDK service powering RAG tutoring, visual lessons, assessments, and analytics.",
)

ALLOWED_ORIGINS = [
    origin.strip()
    for origin in os.getenv("AI_ALLOWED_ORIGINS", "http://127.0.0.1:8082,http://localhost:8082").split(",")
    if origin.strip()
]

app.add_middleware(
    CORSMiddleware,
    allow_origins=ALLOWED_ORIGINS,
    allow_credentials=True,
    allow_methods=["GET", "POST", "OPTIONS"],
    allow_headers=["Content-Type", "Accept", "X-AI-Service-Key"],
)


# START: verify_internal_service_key - Enforces X-AI-Service-Key when AI_SERVICE_SECRET is set in production
@app.middleware("http")
async def verify_internal_service_key(request: Request, call_next):
    secret = os.getenv("AI_SERVICE_SECRET", "").strip()
    if secret and request.url.path != "/health" and request.method != "OPTIONS":
        provided = request.headers.get("X-AI-Service-Key", "").strip()
        if provided != secret:
            return JSONResponse(status_code=401, content={"detail": "Invalid or missing X-AI-Service-Key."})
    return await call_next(request)
# END: verify_internal_service_key
# END: FastAPI Application Initialization


# START: Pydantic Request Schemas
class BaseAiRequest(BaseModel):
    preferred_language: str = "Hinglish"
    learning_style: str = "visual_diagrams"
    current_level: str = "intermediate"
    custom_api_key: str | None = None
    exam_name: str | None = None
    subject_name: str | None = None
    syllabus: str | None = None
    pyq_paper: str | None = None


# START: build_context_prefix - Injects active Exam, Subject, Syllabus, and PYQ paper into AI prompts
def build_context_prefix(payload: BaseAiRequest) -> str:
    """Format optional course/exam grounding metadata into a strict Gemini instruction block."""
    parts: list[str] = []
    if payload.exam_name:
        parts.append(f"ACTIVE EXAM: {payload.exam_name}")
    if payload.subject_name:
        parts.append(f"ACTIVE SUBJECT: {payload.subject_name}")
    if payload.syllabus:
        parts.append(f"OFFICIAL SYLLABUS (stay strictly within these units):\n{payload.syllabus[:12000]}")
    if payload.pyq_paper:
        parts.append(f"PREVIOUS YEAR QUESTION PAPER (match pattern & difficulty):\n{payload.pyq_paper[:10000]}")
    return "\n\n".join(parts)
# END: build_context_prefix


class ReverseEngineerRequest(BaseAiRequest):
    exam_title: str
    syllabus_pdf_path: str | None = None
    past_paper_pdf_path: str | None = None


class LessonRequest(BaseAiRequest):
    course_title: str
    unit_name: str
    topic_title: str


class QuestionBankRequest(BaseAiRequest):
    course_title: str
    topic_title: str
    count: int = Field(default=6, ge=1, le=20)
    pattern_notes: str = ""


class RagDoubtRequest(BaseAiRequest):
    question: str
    pdf_paths: list[str] = Field(default_factory=list)


class PhotoDoubtRequest(BaseAiRequest):
    image_base64: str
    prompt_hint: str = "Solve this step by step"


class FlashcardsRequest(BaseAiRequest):
    topic_title: str
    weak_concepts: list[str] = Field(default_factory=list)
    count: int = Field(default=6, ge=1, le=20)


class StudyPlanRequest(BaseAiRequest):
    exam_title: str
    exam_date: str
    daily_minutes: int = Field(default=60, ge=10, le=720)
    topics: list[dict[str, Any]] = Field(default_factory=list)


class GradeRubricRequest(BaseAiRequest):
    question: str
    student_answer: str
    rubric: list[dict[str, Any]] = Field(default_factory=list)
    max_marks: int = Field(default=10, ge=1, le=100)


class VivaRequest(BaseAiRequest):
    topic_title: str
    conversation_history: list[dict[str, str]] = Field(default_factory=list)
    student_reply: str


class CodeReviewRequest(BaseAiRequest):
    language: str
    problem_statement: str
    student_code: str


class AnalyticsRequest(BaseAiRequest):
    mode: Literal["churn", "bottlenecks", "weekly_digest"]
    student_metrics: dict[str, Any] = Field(default_factory=dict)
    topic_stats: list[dict[str, Any]] = Field(default_factory=list)
    learner_name: str = "Learner"
    weekly_stats: dict[str, Any] = Field(default_factory=dict)
    audience: str = "student"
# END: Pydantic Request Schemas


# START: Health & PDF Text Extraction Endpoints
@app.get("/health")
def health_check() -> dict[str, str]:
    """Simple readiness probe for Laravel and deployment monitors."""
    return {"status": "ok", "service": "mudgal-study-python-ai"}


@app.post("/ai/extract-pdf")
async def extract_pdf_endpoint(file: UploadFile = File(...)) -> dict[str, Any]:
    """Extract plain text from an uploaded PDF file using pypdf."""
    try:
        raw_bytes = await file.read()
        reader = PdfReader(io.BytesIO(raw_bytes))
        pages: list[str] = []
        for idx, page in enumerate(reader.pages, start=1):
            text = (page.extract_text() or "").strip()
            if text:
                pages.append(f"--- Page {idx} ---\n{text}")
        extracted = "\n\n".join(pages).strip()
        return {"filename": file.filename, "pages": len(reader.pages), "text": extracted}
    except Exception as exc:
        raise HTTPException(status_code=400, detail=f"Could not extract PDF text: {exc}") from exc
# END: Health & PDF Text Extraction Endpoints


# START: Course Builder Endpoints
@app.post("/ai/reverse-engineer")
def ai_reverse_engineer(payload: ReverseEngineerRequest) -> dict[str, Any]:
    """Cross-reference Syllabus and Past Paper PDFs into weightage and priorities."""
    try:
        return course_builder_engine.reverse_engineer_exam(
            exam_title=payload.exam_title,
            syllabus_pdf_path=payload.syllabus_pdf_path,
            past_paper_pdf_path=payload.past_paper_pdf_path,
            preferred_language=payload.preferred_language,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/lesson")
def ai_lesson(payload: LessonRequest) -> dict[str, Any]:
    """Generate a structured Markdown lesson, Mermaid diagram, and prerequisite tags."""
    try:
        ctx = build_context_prefix(payload)
        enriched_course = f"{payload.course_title}" + (f"\n\n{ctx}" if ctx else "")
        return course_builder_engine.generate_visual_lesson(
            course_title=enriched_course,
            unit_name=payload.unit_name,
            topic_title=payload.topic_title,
            preferred_language=payload.preferred_language,
            learning_style=payload.learning_style,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/question-bank")
def ai_question_bank(payload: QuestionBankRequest) -> dict[str, Any]:
    """Generate difficulty-tagged MCQs and numericals matching exam patterns."""
    try:
        ctx = build_context_prefix(payload)
        notes = f"{payload.pattern_notes}\n\n{ctx}".strip() if ctx else payload.pattern_notes
        return course_builder_engine.generate_question_bank(
            course_title=payload.exam_name or payload.course_title,
            topic_title=payload.topic_title,
            count=payload.count,
            pattern_notes=notes,
            preferred_language=payload.preferred_language,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc
# END: Course Builder Endpoints


# START: Core Tutoring & RAG Endpoints
@app.post("/ai/rag-doubt")
def ai_rag_doubt(payload: RagDoubtRequest) -> dict[str, Any]:
    """Answer student doubts grounded in uploaded PDFs using Socratic hints."""
    try:
        ctx = build_context_prefix(payload)
        grounded_question = f"{ctx}\n\nSTUDENT QUESTION: {payload.question}" if ctx else payload.question
        return tutor_rag_engine.ground_and_answer_rag(
            question=grounded_question,
            pdf_paths=payload.pdf_paths,
            preferred_language=payload.preferred_language,
            learning_style=payload.learning_style,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/photo-doubt")
def ai_photo_doubt(payload: PhotoDoubtRequest) -> dict[str, Any]:
    """Solve handwritten notes, diagrams, or textbook images via Gemini Vision."""
    try:
        return tutor_rag_engine.solve_multimodal_doubt(
            image_base64=payload.image_base64,
            prompt_hint=payload.prompt_hint,
            preferred_language=payload.preferred_language,
            learning_style=payload.learning_style,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/flashcards")
def ai_flashcards(payload: FlashcardsRequest) -> dict[str, Any]:
    """Extract weak concepts into SM-2 spaced-repetition flashcards."""
    try:
        return tutor_rag_engine.generate_sm2_flashcards(
            topic_title=payload.topic_title,
            weak_concepts=payload.weak_concepts,
            count=payload.count,
            preferred_language=payload.preferred_language,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/study-plan")
def ai_study_plan(payload: StudyPlanRequest) -> dict[str, Any]:
    """Build or rebalance a daily adaptive study schedule up to the target exam date."""
    try:
        ctx = build_context_prefix(payload)
        exam_label = f"{payload.exam_title}" + (f" ({ctx})" if ctx else "")
        return tutor_rag_engine.build_adaptive_schedule(
            exam_title=exam_label,
            exam_date=payload.exam_date,
            daily_minutes=payload.daily_minutes,
            topics=payload.topics,
            preferred_language=payload.preferred_language,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc
# END: Core Tutoring & RAG Endpoints


# START: Assessment, Viva & Code Analysis Endpoints
@app.post("/ai/grade-rubric")
def ai_grade_rubric(payload: GradeRubricRequest) -> dict[str, Any]:
    """Grade long-form answers against an instructor rubric."""
    try:
        return assessment_engine.grade_subjective_rubric(
            question=payload.question,
            student_answer=payload.student_answer,
            rubric=payload.rubric,
            max_marks=payload.max_marks,
            preferred_language=payload.preferred_language,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/viva")
def ai_viva(payload: VivaRequest) -> dict[str, Any]:
    """Conduct one realistic oral/technical mock interview turn."""
    try:
        return assessment_engine.run_viva_turn(
            topic_title=payload.topic_title,
            conversation_history=payload.conversation_history,
            student_reply=payload.student_reply,
            preferred_language=payload.preferred_language,
            current_level=payload.current_level,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc


@app.post("/ai/code-review")
def ai_code_review(payload: CodeReviewRequest) -> dict[str, Any]:
    """Analyze student code for Big-O complexity, edge cases, and debugging hints."""
    try:
        return assessment_engine.analyze_code_submission(
            language=payload.language,
            problem_statement=payload.problem_statement,
            student_code=payload.student_code,
            preferred_language=payload.preferred_language,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc
# END: Assessment, Viva & Code Analysis Endpoints


# START: Retention & Analytics Endpoint
@app.post("/ai/analytics")
def ai_analytics(payload: AnalyticsRequest) -> dict[str, Any]:
    """Unified analytics route dispatching churn risk, cohort bottlenecks, or weekly digests."""
    try:
        if payload.mode == "churn":
            return analytics_engine.predict_churn_risk(
                student_metrics=payload.student_metrics,
                preferred_language=payload.preferred_language,
                custom_api_key=payload.custom_api_key,
            )
        if payload.mode == "bottlenecks":
            return analytics_engine.detect_cohort_bottlenecks(
                topic_stats=payload.topic_stats,
                preferred_language=payload.preferred_language,
                custom_api_key=payload.custom_api_key,
            )
        return analytics_engine.generate_weekly_digest(
            learner_name=payload.learner_name,
            weekly_stats=payload.weekly_stats,
            audience=payload.audience,
            preferred_language=payload.preferred_language,
            custom_api_key=payload.custom_api_key,
        )
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc)) from exc
# END: Retention & Analytics Endpoint


"""END: main.py"""
