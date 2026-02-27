import React from 'react';
import { Report } from '../types';
import { useLanguage } from '../contexts/LanguageContext';

interface ReportCardProps {
  report: Report;
}

const statusColors = {
  citizen: 'bg-blue-100 text-blue-800',
  developing: 'bg-yellow-100 text-yellow-800',
  verified: 'bg-green-100 text-green-800',
  disputed: 'bg-red-100 text-red-800',
};

const ReportCard: React.FC<ReportCardProps> = ({ report }) => {
  const { t } = useLanguage();

  return (
    <div className="bg-white rounded-lg shadow p-4 mb-4 border border-gray-200">
      <div className="flex justify-between items-start mb-2">
        <h3 className="text-lg font-semibold">{report.title}</h3>
        <span className={`px-2 py-1 rounded text-xs font-medium ${statusColors[report.status]}`}>
          {t(`status.${report.status}`)}
        </span>
      </div>
      
      <p className="text-gray-700 mb-3">{report.body}</p>
      
      {report.media && report.media.length > 0 && (
        <div className="flex gap-2 mb-3">
          {report.media.filter(m => m.type === 'image').map(media => (
            <img
              key={media.id}
              src={media.thumbnail_url || media.url}
              alt="Report media"
              className="w-20 h-20 object-cover rounded"
            />
          ))}
        </div>
      )}
      
      <div className="flex justify-between items-center text-sm text-gray-500">
        <div>
          <span className="mr-4">👍 {report.confirmations_count}</span>
          <span>👎 {report.disputes_count}</span>
        </div>
        <div>
          <span className="mr-2">{report.ward?.name}</span>
          <span>{new Date(report.created_at).toLocaleDateString()}</span>
        </div>
      </div>
    </div>
  );
};

export default ReportCard;
