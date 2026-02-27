import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import api from '../services/api';
import ReportCard from '../components/ReportCard';
import { useLanguage } from '../contexts/LanguageContext';
import { useAuth } from '../contexts/AuthContext';
import { Report, Ward } from '../types';

const Home: React.FC = () => {
  const { t } = useLanguage();
  const { user } = useAuth();
  const [reports, setReports] = useState<Report[]>([]);
  const [wards, setWards] = useState<Ward[]>([]);
  const [selectedWard, setSelectedWard] = useState<number | null>(user?.ward_id || null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchWards();
    fetchReports();
  }, [selectedWard]);

  const fetchWards = async () => {
    try {
      const response = await api.get('/wards');
      setWards(response.data.data);
    } catch (error) {
      console.error('Failed to fetch wards', error);
    }
  };

  const fetchReports = async () => {
    setLoading(true);
    try {
      const params = selectedWard ? { ward_id: selectedWard } : {};
      const response = await api.get('/reports', { params });
      setReports(response.data.data);
    } catch (error) {
      console.error('Failed to fetch reports', error);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-4xl mx-auto p-4">
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-3xl font-bold">{t('app.title')}</h1>
        <Link
          to="/submit"
          className="px-4 py-2 bg-primary-600 text-white rounded hover:bg-primary-700"
        >
          {t('nav.submit')}
        </Link>
      </div>

      <div className="mb-6">
        <label className="block text-sm font-medium mb-2">Filter by Ward</label>
        <select
          value={selectedWard || ''}
          onChange={(e) => setSelectedWard(e.target.value ? Number(e.target.value) : null)}
          className="w-full p-2 border rounded"
        >
          <option value="">All Wards</option>
          {wards.map(ward => (
            <option key={ward.id} value={ward.id}>{ward.name}</option>
          ))}
        </select>
      </div>

      {loading ? (
        <div className="text-center py-8">Loading...</div>
      ) : reports.length === 0 ? (
        <div className="text-center py-8 text-gray-500">No reports found</div>
      ) : (
        <div>
          {reports.map(report => (
            <ReportCard key={report.id} report={report} />
          ))}
        </div>
      )}
    </div>
  );
};

export default Home;
