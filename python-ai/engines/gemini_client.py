"""START: gemini_client.py - Shared Google GenAI SDK client, parent .env loader, PDF reader, and JSON/Mermaid sanitizers."""

from __future__ import annotations

import json
import os
import re
import time
from pathlib import Path
from typing import Any

from dotenv import load_dotenv
from google import genai
from google.genai import types
from pypdf import PdfReader

# START: Load GEMINI_API_KEY directly from parent Laravel ../.env
BASE_DIR = Path(__file__).resolve().parent.parent
PARENT_ENV_PATH = BASE_DIR.parent / ".env"

if PARENT_ENV_PATH.exists():
    load_dotenv(dotenv_path=PARENT_ENV_PATH, override=True)
else:
    load_dotenv(override=True)

DEFAULT_MODEL = os.getenv("GEMINI_MODEL", "gemini-3.8-flash")
# END: Load GEMINI_API_KEY directly from parent Laravel ../.env


# START: get_genai_client - Returns an authenticated google-genai Client preferring a per-request user key
def get_genai_client(custom_api_key: str | None = None) -> genai.Client:
    """Create a Google GenAI client using a user-supplied key or GEMINI_API_KEY from ../.env."""
    api_key = (custom_api_key or "").strip() or os.getenv("GEMINI_API_KEY", "").strip()
    if not api_key:
        raise RuntimeError(
            "GEMINI_API_KEY is missing. Set it in the root .env file or pass custom_api_key."
        )
    return genai.Client(api_key=api_key)
# END: get_genai_client


# START: build_persona_header - Shared adaptive prompt instructions for language, style, and level
def build_persona_header(
    preferred_language: str = "Hinglish",
    learning_style: str = "visual_diagrams",
    current_level: str = "intermediate",
) -> str:
    """Build the standardized tutor persona header injected into every AI call."""
    return (
        "ROLE: You are an expert Mudgal-Study AI Professor.\n"
        f"PREFERRED LANGUAGE: {preferred_language} "
        "(explain clearly in this language while keeping technical terms, formulas, and code keywords in English).\n"
        f"LEARNING STYLE: {learning_style}.\n"
        f"CURRENT LEVEL: {current_level}.\n"
        "QUALITY BAR: Accurate, structured, exam-oriented, zero fluff, zero fabricated facts."
    )
# END: build_persona_header


# START: extract_pdf_text - Extracts readable text from a PDF path safely using pypdf
def extract_pdf_text(pdf_path: str, max_chars: int = 120_000) -> str:
    """Read and concatenate text from a local PDF file up to max_chars."""
    path = Path(pdf_path)
    if not path.exists():
        raise FileNotFoundError(f"PDF file not found: {pdf_path}")

    reader = PdfReader(str(path))
    chunks: list[str] = []
    total = 0

    for page_index, page in enumerate(reader.pages, start=1):
        text = (page.extract_text() or "").strip()
        if not text:
            continue
        block = f"\n--- Page {page_index} ---\n{text}"
        if total + len(block) > max_chars:
            chunks.append(block[: max(0, max_chars - total)])
            break
        chunks.append(block)
        total += len(block)

    return "\n".join(chunks).strip()
# END: extract_pdf_text


# START: load_pdf_part - Reads a PDF as Gemini Part bytes for native multimodal understanding
def load_pdf_part(pdf_path: str, max_bytes: int = 15 * 1024 * 1024) -> types.Part:
    """Return a google-genai Part object containing raw PDF bytes."""
    path = Path(pdf_path)
    if not path.exists():
        raise FileNotFoundError(f"PDF file not found: {pdf_path}")
    data = path.read_bytes()
    if len(data) > max_bytes:
        raise ValueError("PDF exceeds the 15 MB inline limit.")
    return types.Part.from_bytes(data=data, mime_type="application/pdf")
# END: load_pdf_part


# START: _call_with_retry - Retries transient 503/429 spikes with short exponential backoff
def _call_with_retry(fn, max_attempts: int = 3, base_delay: float = 1.5):
    """Execute a Gemini API call, retrying temporary 503/429/UNAVAILABLE errors cleanly."""
    last_error = None
    for attempt in range(1, max_attempts + 1):
        try:
            return fn()
        except Exception as exc:
            last_error = exc
            msg = str(exc).upper()
            retryable = any(code in msg for code in ("503", "429", "UNAVAILABLE", "RESOURCE_EXHAUSTED"))
            if not retryable or attempt == max_attempts:
                raise
            time.sleep(base_delay * attempt)
    raise last_error
# END: _call_with_retry


# START: generate_json - Calls Gemini requesting strict JSON output with thinking_config and retry
def generate_json(
    prompt_parts: list[Any],
    *,
    model: str = DEFAULT_MODEL,
    custom_api_key: str | None = None,
    thinking_level: str = "MEDIUM",
) -> dict[str, Any]:
    """Execute a structured JSON generation call against Gemini and return a parsed dict."""
    client = get_genai_client(custom_api_key)
    response = _call_with_retry(
        lambda: client.models.generate_content(
            model=model,
            contents=prompt_parts,
            config=types.GenerateContentConfig(
                thinking_config=types.ThinkingConfig(thinking_level=thinking_level),
                response_mime_type="application/json",
            ),
        )
    )
    raw = (response.text or "").strip()
    return parse_json_payload(raw)
# END: generate_json


# START: generate_text - Calls Gemini for Markdown/plain-text responses with thinking_config and retry
def generate_text(
    prompt_parts: list[Any],
    *,
    model: str = DEFAULT_MODEL,
    custom_api_key: str | None = None,
    thinking_level: str = "MEDIUM",
) -> str:
    """Execute a text/Markdown generation call against Gemini."""
    client = get_genai_client(custom_api_key)
    response = _call_with_retry(
        lambda: client.models.generate_content(
            model=model,
            contents=prompt_parts,
            config=types.GenerateContentConfig(
                thinking_config=types.ThinkingConfig(thinking_level=thinking_level),
            ),
        )
    )
    return (response.text or "").strip()
# END: generate_text


# START: parse_json_payload - Strips optional markdown fences before json.loads
def parse_json_payload(raw: str) -> dict[str, Any]:
    """Safely parse JSON even if the model wraps it in markdown fences."""
    cleaned = raw.strip()
    fence_match = re.match(r"^```(?:json)?\s*(.*?)\s*```$", cleaned, flags=re.IGNORECASE | re.DOTALL)
    if fence_match:
        cleaned = fence_match.group(1).strip()

    parsed = json.loads(cleaned)
    if not isinstance(parsed, dict):
        raise ValueError("Expected a JSON object from Gemini response.")
    return parsed
# END: parse_json_payload


# START: sanitize_mermaid - Ensures clean graph TD or mindmap Mermaid syntax
def sanitize_mermaid(diagram: str) -> str:
    """Strip backtick fences and guarantee a valid graph TD or mindmap header."""
    cleaned = (diagram or "").strip()
    fence_match = re.match(r"^```(?:mermaid)?\s*(.*?)\s*```$", cleaned, flags=re.IGNORECASE | re.DOTALL)
    if fence_match:
        cleaned = fence_match.group(1).strip()

    if not cleaned:
        return 'graph TD\n    A["Topic Overview"] --> B["Core Concepts"]\n    B --> C["Practice"]'

    if not re.match(r"^(graph\s+(?:TD|TB|LR)|mindmap)\b", cleaned, flags=re.IGNORECASE):
        safe_label = cleaned[:80].replace('"', "'").replace("\n", " ")
        return f'graph TD\n    A["Key Concept"] --> B["{safe_label}"]'

    return cleaned
# END: sanitize_mermaid


"""END: gemini_client.py"""
