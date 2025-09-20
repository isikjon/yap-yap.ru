const isDevelopment = import.meta.env.DEV;
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'https://yap-yap.ru';

export const API_CONFIG = {
  BASE_URL: API_BASE_URL,
  IS_DEVELOPMENT: isDevelopment,
  ENDPOINTS: {
    CATALOG: '/?action=get_ucats_catalog'
  }
} as const;

export const getImageUrl = (imagePath: string): string => {
  if (!imagePath) return '';
  
  if (imagePath.startsWith('http')) {
    return imagePath;
  }
  
  const cleanPath = imagePath.startsWith('/') ? imagePath.slice(1) : imagePath;
  
  return `${API_BASE_URL}/${cleanPath}`;
}; 