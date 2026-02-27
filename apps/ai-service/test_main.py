import pytest
from fastapi.testclient import TestClient
from main import app

client = TestClient(app)


def test_root_endpoint():
    response = client.get("/")
    assert response.status_code == 200
    assert response.json()["service"] == "Indigenous News AI Service"


def test_transcribe_endpoint():
    request_data = {
        "report_id": 1,
        "audio_path": "test/audio.webm",
        "language": "zu"
    }
    response = client.post("/transcribe", json=request_data)
    assert response.status_code == 200
    data = response.json()
    assert data["report_id"] == 1
    assert data["language"] == "zu"
    assert "transcribed_text" in data


def test_classify_endpoint():
    request_data = {
        "text": "The hospital needs more resources",
        "language": "en"
    }
    response = client.post("/classify", json=request_data)
    assert response.status_code == 200
    data = response.json()
    assert "tags" in data
    assert "category" in data
    assert data["category"] == "health"


def test_neutrality_check_endpoint():
    request_data = {
        "text": "This is a neutral report about local events",
        "language": "en"
    }
    response = client.post("/neutrality-check", json=request_data)
    assert response.status_code == 200
    data = response.json()
    assert "neutrality_score" in data
    assert "hate_speech_detected" in data
    assert data["hate_speech_detected"] is False


def test_neutrality_check_hate_speech():
    request_data = {
        "text": "We should attack and destroy them",
        "language": "en"
    }
    response = client.post("/neutrality-check", json=request_data)
    assert response.status_code == 200
    data = response.json()
    assert data["hate_speech_detected"] is True
    assert data["recommendation"] == "review_required"


def test_health_endpoint():
    response = client.get("/health")
    assert response.status_code == 200
    assert response.json()["status"] == "healthy"
