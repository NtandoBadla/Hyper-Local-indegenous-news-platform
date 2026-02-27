from fastapi import FastAPI, File, UploadFile, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import List, Optional
import logging

app = FastAPI(title="Indigenous News AI Service", version="1.0.0")

# CORS configuration
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)


class TranscriptionRequest(BaseModel):
    report_id: int
    audio_path: str
    language: str


class TranscriptionResponse(BaseModel):
    report_id: int
    transcribed_text: str
    language: str
    confidence: float


class ClassificationRequest(BaseModel):
    text: str
    language: str


class ClassificationResponse(BaseModel):
    tags: List[str]
    category: str
    confidence: float


class NeutralityCheckRequest(BaseModel):
    text: str
    language: str


class NeutralityCheckResponse(BaseModel):
    neutrality_score: float
    bias_indicators: List[str]
    hate_speech_detected: bool
    recommendation: str


@app.get("/")
def root():
    return {
        "service": "Indigenous News AI Service",
        "version": "1.0.0",
        "status": "operational"
    }


@app.post("/transcribe", response_model=TranscriptionResponse)
async def transcribe_audio(request: TranscriptionRequest):
    """
    Transcribe audio to text using Whisper model.
    This is a placeholder - integrate with actual Whisper API or local model.
    """
    try:
        logger.info(f"Transcribing audio for report {request.report_id}")
        
        # Placeholder for Whisper transcription
        # In production, use: openai.Audio.transcribe() or local whisper model
        transcribed_text = "[Transcription placeholder - integrate Whisper model here]"
        
        return TranscriptionResponse(
            report_id=request.report_id,
            transcribed_text=transcribed_text,
            language=request.language,
            confidence=0.85
        )
    except Exception as e:
        logger.error(f"Transcription error: {str(e)}")
        raise HTTPException(status_code=500, detail="Transcription failed")


@app.post("/classify", response_model=ClassificationResponse)
async def classify_content(request: ClassificationRequest):
    """
    Classify content and extract tags.
    Uses keyword matching and NLP for categorization.
    """
    try:
        logger.info(f"Classifying content in {request.language}")
        
        # Placeholder keyword extraction
        keywords = {
            'zu': ['isibhedlela', 'umgwaqo', 'amanzi', 'ugesi', 'ukudla'],
            'xh': ['isibhedlele', 'indlela', 'amanzi', 'umbane', 'ukutya'],
            'en': ['hospital', 'road', 'water', 'electricity', 'food']
        }
        
        text_lower = request.text.lower()
        detected_tags = []
        
        for keyword in keywords.get(request.language, keywords['en']):
            if keyword in text_lower:
                detected_tags.append(keyword)
        
        # Categorization logic
        category = "general"
        if any(word in text_lower for word in ['hospital', 'isibhedlela', 'isibhedlele', 'health']):
            category = "health"
        elif any(word in text_lower for word in ['road', 'umgwaqo', 'indlela', 'transport']):
            category = "infrastructure"
        elif any(word in text_lower for word in ['water', 'amanzi', 'electricity', 'ugesi', 'umbane']):
            category = "utilities"
        
        return ClassificationResponse(
            tags=detected_tags[:5],
            category=category,
            confidence=0.75
        )
    except Exception as e:
        logger.error(f"Classification error: {str(e)}")
        raise HTTPException(status_code=500, detail="Classification failed")


@app.post("/neutrality-check", response_model=NeutralityCheckResponse)
async def check_neutrality(request: NeutralityCheckRequest):
    """
    Check content for neutrality and hate speech.
    This is a placeholder - integrate with actual hate speech detection models.
    """
    try:
        logger.info(f"Checking neutrality for {request.language} content")
        
        # Placeholder hate speech detection
        hate_keywords = ['hate', 'kill', 'destroy', 'attack']
        text_lower = request.text.lower()
        
        hate_speech_detected = any(keyword in text_lower for keyword in hate_keywords)
        
        # Simple neutrality scoring (placeholder)
        bias_indicators = []
        neutrality_score = 0.8
        
        if hate_speech_detected:
            neutrality_score = 0.2
            bias_indicators.append("Potential hate speech detected")
        
        # Emotional language detection
        emotional_words = ['amazing', 'terrible', 'worst', 'best', 'horrible']
        if any(word in text_lower for word in emotional_words):
            neutrality_score -= 0.2
            bias_indicators.append("Emotional language detected")
        
        recommendation = "approved" if neutrality_score >= 0.6 else "review_required"
        
        return NeutralityCheckResponse(
            neutrality_score=max(0.0, min(1.0, neutrality_score)),
            bias_indicators=bias_indicators,
            hate_speech_detected=hate_speech_detected,
            recommendation=recommendation
        )
    except Exception as e:
        logger.error(f"Neutrality check error: {str(e)}")
        raise HTTPException(status_code=500, detail="Neutrality check failed")


@app.get("/health")
def health_check():
    return {"status": "healthy"}


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)
