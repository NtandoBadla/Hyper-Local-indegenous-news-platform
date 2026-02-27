import { openDB, DBSchema, IDBPDatabase } from 'idb';
import { OfflineReport } from '../types';

interface NewsDB extends DBSchema {
  reports: {
    key: string;
    value: OfflineReport;
    indexes: { 'by-synced': boolean };
  };
}

let db: IDBPDatabase<NewsDB>;

export const initDB = async () => {
  db = await openDB<NewsDB>('indigenous-news-db', 1, {
    upgrade(db) {
      const reportStore = db.createObjectStore('reports', { keyPath: 'id' });
      reportStore.createIndex('by-synced', 'synced');
    },
  });
  return db;
};

export const addOfflineReport = async (report: OfflineReport) => {
  if (!db) await initDB();
  return db.add('reports', report);
};

export const getOfflineReports = async () => {
  if (!db) await initDB();
  return db.getAllFromIndex('reports', 'by-synced', false);
};

export const markReportSynced = async (id: string) => {
  if (!db) await initDB();
  const report = await db.get('reports', id);
  if (report) {
    report.synced = true;
    await db.put('reports', report);
  }
};

export const deleteOfflineReport = async (id: string) => {
  if (!db) await initDB();
  return db.delete('reports', id);
};
