import React, { createContext, useContext, useState, ReactNode } from 'react';
import { Language } from '../types';

interface LanguageContextType {
  language: Language;
  setLanguage: (lang: Language) => void;
  t: (key: string) => string;
}

const translations: Record<Language, Record<string, string>> = {
  zu: {
    'app.title': 'Izindaba Zendawo',
    'nav.home': 'Ikhaya',
    'nav.submit': 'Thumela Umbiko',
    'nav.myReports': 'Imibiko Yami',
    'submit.title': 'Thumela Umbiko',
    'submit.ward': 'Khetha Iwadi',
    'submit.language': 'Ulimi',
    'submit.reportTitle': 'Isihloko',
    'submit.reportBody': 'Umbiko',
    'submit.voice': 'Rekhoda Izwi',
    'submit.image': 'Faka Isithombe',
    'submit.button': 'Thumela',
    'status.citizen': 'Umbiko Womakhelwane',
    'status.developing': 'Iyaqhubeka',
    'status.verified': 'Iqinisekisiwe',
    'status.disputed': 'Iyaphikiswa',
  },
  xh: {
    'app.title': 'Iindaba Zendawo',
    'nav.home': 'Ikhaya',
    'nav.submit': 'Thumela Ingxelo',
    'nav.myReports': 'Iingxelo Zam',
    'submit.title': 'Thumela Ingxelo',
    'submit.ward': 'Khetha Iwadi',
    'submit.language': 'Ulwimi',
    'submit.reportTitle': 'Isihloko',
    'submit.reportBody': 'Ingxelo',
    'submit.voice': 'Rekhoda Ilizwi',
    'submit.image': 'Faka Umfanekiso',
    'submit.button': 'Thumela',
    'status.citizen': 'Ingxelo Yommi',
    'status.developing': 'Iyaqhubeka',
    'status.verified': 'Iqinisekisiwe',
    'status.disputed': 'Iyaphikiswa',
  },
  en: {
    'app.title': 'Local News',
    'nav.home': 'Home',
    'nav.submit': 'Submit Report',
    'nav.myReports': 'My Reports',
    'submit.title': 'Submit Report',
    'submit.ward': 'Select Ward',
    'submit.language': 'Language',
    'submit.reportTitle': 'Title',
    'submit.reportBody': 'Report',
    'submit.voice': 'Record Voice',
    'submit.image': 'Add Image',
    'submit.button': 'Submit',
    'status.citizen': 'Citizen Report',
    'status.developing': 'Developing',
    'status.verified': 'Verified',
    'status.disputed': 'Disputed',
  },
};

const LanguageContext = createContext<LanguageContextType | undefined>(undefined);

export const LanguageProvider: React.FC<{ children: ReactNode }> = ({ children }) => {
  const [language, setLanguage] = useState<Language>('zu');

  const t = (key: string): string => {
    return translations[language][key] || key;
  };

  return (
    <LanguageContext.Provider value={{ language, setLanguage, t }}>
      {children}
    </LanguageContext.Provider>
  );
};

export const useLanguage = () => {
  const context = useContext(LanguageContext);
  if (!context) {
    throw new Error('useLanguage must be used within LanguageProvider');
  }
  return context;
};
