# AI Service

FastAPI microservice for Indigenous News Platform AI operations.

## Features

- **Audio Transcription**: Whisper-based transcription (placeholder)
- **Content Classification**: Keyword extraction and categorization
- **Neutrality Check**: Hate speech detection and bias analysis

## Endpoints

### POST /transcribe
Transcribe audio to text.

**Request:**
```json
{
  "report_id": 1,
  "audio_path": "path/to/audio.webm",
  "language": "zu"
}
```

**Response:**
```json
{
  "report_id": 1,
  "transcribed_text": "Transcribed content...",
  "language": "zu",
  "confidence": 0.85
}
```

### POST /classify
Classify content and extract tags.

**Request:**
```json
{
  "text": "Report content...",
  "language": "zu"
}
```

**Response:**
```json
{
  "tags": ["health", "hospital"],
  "category": "health",
  "confidence": 0.75
}
```

### POST /neutrality-check
Check content neutrality and detect hate speech.

**Request:**
```json
{
  "text": "Report content...",
  "language": "zu"
}
```

**Response:**
```json
{
  "neutrality_score": 0.8,
  "bias_indicators": [],
  "hate_speech_detected": false,
  "recommendation": "approved"
}
```

## Setup

```bash
pip install -r requirements.txt
uvicorn main:app --reload --port 8001
```

## Integration Notes

- Replace placeholder transcription with actual Whisper model
- Integrate proper hate speech detection models
- Add language-specific NLP models for IsiZulu and IsiXhosa
- Implement proper error handling and retry logic

## Security

- Never auto-publish content
- All AI outputs are suggestions only
- Human review required before publication
