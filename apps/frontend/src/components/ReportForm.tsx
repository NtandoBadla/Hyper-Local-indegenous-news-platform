import React, { useState, useRef, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api';
import { addOfflineReport } from '../services/db';
import { useLanguage } from '../contexts/LanguageContext';
import { useAuth } from '../contexts/AuthContext';
import { Ward, Language, OfflineReport } from '../types';

const ReportForm: React.FC = () => {
  const { t, language } = useLanguage();
  const { user } = useAuth();
  const navigate = useNavigate();

  const [wards, setWards] = useState<Ward[]>([]);
  const [wardId, setWardId] = useState<number>(user?.ward_id || 0);
  const [reportLanguage, setReportLanguage] = useState<Language>(language);
  const [title, setTitle] = useState('');
  const [body, setBody] = useState('');
  const [images, setImages] = useState<File[]>([]);
  const [audioBlob, setAudioBlob] = useState<Blob | null>(null);
  const [isRecording, setIsRecording] = useState(false);
  const [recordingTime, setRecordingTime] = useState(0);
  const [isSubmitting, setIsSubmitting] = useState(false);

  const mediaRecorderRef = useRef<MediaRecorder | null>(null);
  const audioChunksRef = useRef<Blob[]>([]);
  const timerRef = useRef<NodeJS.Timeout | null>(null);

  useEffect(() => {
    fetchWards();
  }, []);

  const fetchWards = async () => {
    try {
      const response = await api.get('/wards');
      setWards(response.data.data);
    } catch (error) {
      console.error('Failed to fetch wards', error);
    }
  };

  const startRecording = async () => {
    try {
      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      const mediaRecorder = new MediaRecorder(stream);
      mediaRecorderRef.current = mediaRecorder;
      audioChunksRef.current = [];

      mediaRecorder.ondataavailable = (event) => {
        audioChunksRef.current.push(event.data);
      };

      mediaRecorder.onstop = () => {
        const audioBlob = new Blob(audioChunksRef.current, { type: 'audio/webm' });
        setAudioBlob(audioBlob);
        stream.getTracks().forEach(track => track.stop());
      };

      mediaRecorder.start();
      setIsRecording(true);
      setRecordingTime(0);

      timerRef.current = setInterval(() => {
        setRecordingTime(prev => {
          if (prev >= 60) {
            stopRecording();
            return 60;
          }
          return prev + 1;
        });
      }, 1000);
    } catch (error) {
      alert('Microphone access denied');
    }
  };

  const stopRecording = () => {
    if (mediaRecorderRef.current && isRecording) {
      mediaRecorderRef.current.stop();
      setIsRecording(false);
      if (timerRef.current) clearInterval(timerRef.current);
    }
  };

  const handleImageChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    if (e.target.files) {
      setImages(Array.from(e.target.files).slice(0, 3));
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);

    const formData = new FormData();
    formData.append('ward_id', wardId.toString());
    formData.append('original_language', reportLanguage);
    formData.append('title', title);
    formData.append('body', body);

    if (audioBlob) {
      formData.append('audio', audioBlob, 'recording.webm');
    }

    images.forEach((image, index) => {
      formData.append(`images[${index}]`, image);
    });

    try {
      await api.post('/reports', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      alert('Report submitted successfully!');
      navigate('/');
    } catch (error) {
      if (!navigator.onLine) {
        const offlineReport: OfflineReport = {
          id: `offline-${Date.now()}`,
          ward_id: wardId,
          original_language: reportLanguage,
          title,
          body,
          timestamp: Date.now(),
          synced: false,
        };
        await addOfflineReport(offlineReport);
        alert('You are offline. Report saved locally and will sync when online.');
        navigate('/');
      } else {
        alert('Failed to submit report');
      }
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <div className="max-w-2xl mx-auto p-4">
      <h1 className="text-2xl font-bold mb-6">{t('submit.title')}</h1>
      <form onSubmit={handleSubmit} className="space-y-4">
        <div>
          <label className="block text-sm font-medium mb-2">{t('submit.ward')}</label>
          <select
            value={wardId}
            onChange={(e) => setWardId(Number(e.target.value))}
            className="w-full p-2 border rounded"
            required
          >
            <option value="">Select Ward</option>
            {wards.map(ward => (
              <option key={ward.id} value={ward.id}>{ward.name}</option>
            ))}
          </select>
        </div>

        <div>
          <label className="block text-sm font-medium mb-2">{t('submit.language')}</label>
          <select
            value={reportLanguage}
            onChange={(e) => setReportLanguage(e.target.value as Language)}
            className="w-full p-2 border rounded"
          >
            <option value="zu">IsiZulu</option>
            <option value="xh">IsiXhosa</option>
            <option value="en">English</option>
          </select>
        </div>

        <div>
          <label className="block text-sm font-medium mb-2">{t('submit.reportTitle')}</label>
          <input
            type="text"
            value={title}
            onChange={(e) => setTitle(e.target.value)}
            className="w-full p-2 border rounded"
            required
          />
        </div>

        <div>
          <label className="block text-sm font-medium mb-2">{t('submit.reportBody')}</label>
          <textarea
            value={body}
            onChange={(e) => setBody(e.target.value)}
            className="w-full p-2 border rounded h-32"
            required
          />
        </div>

        <div>
          <label className="block text-sm font-medium mb-2">{t('submit.voice')}</label>
          <div className="flex items-center gap-2">
            {!isRecording ? (
              <button
                type="button"
                onClick={startRecording}
                className="px-4 py-2 bg-red-500 text-white rounded"
                disabled={!!audioBlob}
              >
                🎤 Start Recording
              </button>
            ) : (
              <button
                type="button"
                onClick={stopRecording}
                className="px-4 py-2 bg-gray-500 text-white rounded"
              >
                ⏹ Stop ({recordingTime}s)
              </button>
            )}
            {audioBlob && <span className="text-green-600">✓ Audio recorded</span>}
          </div>
        </div>

        <div>
          <label className="block text-sm font-medium mb-2">{t('submit.image')}</label>
          <input
            type="file"
            accept="image/*"
            multiple
            onChange={handleImageChange}
            className="w-full p-2 border rounded"
          />
          {images.length > 0 && (
            <p className="text-sm text-gray-600 mt-1">{images.length} image(s) selected</p>
          )}
        </div>

        <button
          type="submit"
          disabled={isSubmitting}
          className="w-full py-3 bg-primary-600 text-white rounded font-semibold hover:bg-primary-700 disabled:bg-gray-400"
        >
          {isSubmitting ? 'Submitting...' : t('submit.button')}
        </button>
      </form>
    </div>
  );
};

export default ReportForm;
