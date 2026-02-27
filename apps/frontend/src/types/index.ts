export type Language = 'zu' | 'xh' | 'en';

export type ReportStatus = 'citizen' | 'developing' | 'verified' | 'disputed';

export type UserRole = 'citizen' | 'editor' | 'admin';

export interface User {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  ward_id?: number;
  reputation_score: number;
}

export interface Ward {
  id: number;
  name: string;
  code: string;
  municipality: string;
  province: string;
  geometry?: any;
}

export interface Report {
  id: number;
  user_id: number;
  ward_id: number;
  original_language: Language;
  title: string;
  body: string;
  status: ReportStatus;
  media?: ReportMedia[];
  confirmations_count: number;
  disputes_count: number;
  created_at: string;
  updated_at: string;
  user?: User;
  ward?: Ward;
}

export interface ReportMedia {
  id: number;
  report_id: number;
  type: 'image' | 'audio';
  url: string;
  thumbnail_url?: string;
  duration?: number;
  created_at: string;
}

export interface ReportSubmission {
  ward_id: number;
  original_language: Language;
  title: string;
  body: string;
  audio?: File;
  images?: File[];
}

export interface OfflineReport extends ReportSubmission {
  id: string;
  timestamp: number;
  synced: boolean;
}

export interface AuthContextType {
  user: User | null;
  token: string | null;
  login: (email: string, password: string) => Promise<void>;
  register: (name: string, email: string, password: string, ward_id: number) => Promise<void>;
  logout: () => void;
  loading: boolean;
}

export interface ApiResponse<T> {
  data: T;
  message?: string;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}
