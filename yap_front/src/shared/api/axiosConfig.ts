import axios from 'axios';
import { API_CONFIG } from '../config/api';

export const apiClient = axios.create({
  baseURL: API_CONFIG.BASE_URL,
  timeout: 30000, // Увеличиваем до 30 секунд для медленных UCats API
  headers: {
    'Content-Type': 'application/json',
  },
});

apiClient.interceptors.request.use(
  (config) => {
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Retry функция для UCats API
const retryRequest = async (originalRequest: any, retryCount = 0): Promise<any> => {
  const maxRetries = 2;
  const retryDelay = 1000 * Math.pow(2, retryCount); // Экспоненциальная задержка
  
  if (retryCount >= maxRetries) {
    throw originalRequest;
  }
  
  console.log(`🔄 [API] Retry ${retryCount + 1}/${maxRetries} for ${originalRequest.url} after ${retryDelay}ms`);
  
  await new Promise(resolve => setTimeout(resolve, retryDelay));
  
  try {
    return await apiClient.request(originalRequest);
  } catch (error: any) {
    if (error.code === 'ECONNABORTED' || error.message?.includes('timeout')) {
      return retryRequest(originalRequest, retryCount + 1);
    }
    throw error;
  }
};

apiClient.interceptors.response.use(
  (response) => {
    return response;
  },
  async (error) => {
    // Retry только для таймаутов UCats API
    if (error.code === 'ECONNABORTED' && 
        error.config?.url?.includes('ucats')) {
      try {
        return await retryRequest(error.config);
      } catch (retryError) {
        console.error('🚫 [API] All retries failed for:', error.config?.url);
        return Promise.reject(error);
      }
    }
    
    return Promise.reject(error);
  }
); 