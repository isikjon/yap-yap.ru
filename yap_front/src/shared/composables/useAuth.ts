import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { sendAuthCode, auth, getProfile, logout as logoutApi, updateProfile as updateProfileApi } from '../api';
import { useFavorites } from './useFavorites';
import type { 
  ISendAuthCodeRequest, 
  ISendAuthCodeResponse, 
  IAuthRequest, 
  IAuthResponse,
  ISessionData,
  IGetProfileRequest,
  IGetProfileResponse,
  IUserProfile,
  ILogoutRequest,
  ILogoutResponse,
  IUpdateProfileRequest,
  IUpdateProfileResponse
} from '../types';

export const useAuth = () => {
  const router = useRouter();
  const { initFavorites, clearFavorites } = useFavorites();
  const loading = ref(false);
  const error = ref<string | null>(null);
  const authData = ref<IAuthResponse | null>(null);
  const sessionData = ref<ISessionData | null>(null);
  const userProfile = ref<IUserProfile | null>(null);
  const isAuthorized = ref(false);

  const AUTH_TOKEN_KEY = 'auth_token';
  const AUTH_STATUS_KEY = 'auth_status';
  const AUTH_EXPIRES_KEY = 'auth_expires';
  const USER_PROFILE_KEY = 'user_profile';

  const isTokenValid = (): boolean => {
    const token = localStorage.getItem(AUTH_TOKEN_KEY);
    const expires = localStorage.getItem(AUTH_EXPIRES_KEY);
    const authStatus = localStorage.getItem(AUTH_STATUS_KEY);
    
    if (!token || !expires || authStatus !== 'authorized') {
      return false;
    }
    
    const expirationTime = parseInt(expires, 10);
    const currentTime = Math.floor(Date.now() / 1000);
    
    return currentTime < expirationTime;
  };

  const initFromStorage = async () => {
    if (isTokenValid()) {
      isAuthorized.value = true;
      const profileData = localStorage.getItem(USER_PROFILE_KEY);
      if (profileData) {
        try {
          userProfile.value = JSON.parse(profileData);
        } catch (e) {
          console.error('Error parsing user profile from localStorage:', e);
        }
      }
      
      await initFavorites();
    } else {
      clearAuthData();
    }
  };

  const saveAuthData = (response: IAuthResponse) => {
    localStorage.setItem(AUTH_TOKEN_KEY, response.session_token);
    localStorage.setItem(AUTH_STATUS_KEY, 'authorized');
    localStorage.setItem(AUTH_EXPIRES_KEY, response.expires.toString());
    
    if (response.user_profile) {
      localStorage.setItem(USER_PROFILE_KEY, JSON.stringify(response.user_profile));
      userProfile.value = response.user_profile;
    }
    
    isAuthorized.value = true;
  };

  const sendCode = async (email: string): Promise<ISendAuthCodeResponse | null> => {
    loading.value = true;
    error.value = null;

    console.log("🔧 [useAuth] sendCode вызван для email:", email);

    try {
      const request: ISendAuthCodeRequest = {
        contact: email
      };

      console.log("📡 [useAuth] Отправляем запрос:", request);
      const response = await sendAuthCode(request);
      console.log("📥 [useAuth] Получен ответ от API:", response);
      
      if (response.success) {
        console.log("✅ [useAuth] Код успешно отправлен");
        console.log("🔍 [useAuth] generated_code в ответе:", response.generated_code);
        console.log("⚠️ [useAuth] ВНИМАНИЕ: useAuth НЕ должен устанавливать код в поля ввода!");
        
        sessionData.value = response.session_data;
        return response;
      } else {
        error.value = response.message || 'Ошибка при отправке кода';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при отправке кода';
      console.error('Error sending auth code:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const authenticate = async (
    code: string, 
    name?: string, 
    surname?: string
  ): Promise<IAuthResponse | null> => {
    if (!sessionData.value) {
      error.value = 'Данные сессии отсутствуют';
      return null;
    }

    loading.value = true;
    error.value = null;

    try {
      const request: IAuthRequest = {
        code,
        session_data: sessionData.value
      };

      if (name?.trim()) {
        request.name = name.trim();
      }

      if (surname?.trim()) {
        request.surname = surname.trim();
      }

      const response = await auth(request);
      
      if (response.success) {
        authData.value = response;
        
        saveAuthData(response);
        
        await initFavorites();
        
        return response;
      } else {
        error.value = response.message || 'Ошибка авторизации';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка авторизации';
      console.error('Error authenticating:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const fetchProfile = async (sessionToken?: string): Promise<IGetProfileResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IGetProfileRequest = {};
      
      const token = sessionToken || localStorage.getItem(AUTH_TOKEN_KEY);
      if (token) {
        request.session_token = token;
      }

      const response = await getProfile(request);
      
      if (response.success) {
        userProfile.value = response.user_profile;
        isAuthorized.value = response.is_authorized;
        
        if (response.user_profile) {
          localStorage.setItem(USER_PROFILE_KEY, JSON.stringify(response.user_profile));
        }
        
        return response;
      } else {
        userProfile.value = null;
        isAuthorized.value = false;
        return response;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении профиля';
      console.error('Error fetching profile:', err);
      userProfile.value = null;
      isAuthorized.value = false;
      return null;
    } finally {
      loading.value = false;
    }
  };

  const updateProfile = async (
    name?: string, 
    surname?: string, 
    patronymic?: string
  ): Promise<IUpdateProfileResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const sessionToken = localStorage.getItem(AUTH_TOKEN_KEY);
      
      const request: IUpdateProfileRequest = {};
      
      if (sessionToken) {
        request.session_token = sessionToken;
      }
      
      if (name?.trim()) {
        request.name = name.trim();
      }
      
      if (surname?.trim()) {
        request.surname = surname.trim();
      }
      
      if (patronymic?.trim()) {
        request.patronymic = patronymic.trim();
      }

      const response = await updateProfileApi(request);
      
      if (response.success) {
        if (response.user_profile) {
          userProfile.value = response.user_profile;
          localStorage.setItem(USER_PROFILE_KEY, JSON.stringify(response.user_profile));
        }
        return response;
      } else {
        error.value = response.message || 'Ошибка при обновлении профиля';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при обновлении профиля';
      console.error('Error updating profile:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const logout = async (): Promise<ILogoutResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const sessionToken = localStorage.getItem(AUTH_TOKEN_KEY);
      
      const request: ILogoutRequest = {};
      if (sessionToken) {
        request.session_token = sessionToken;
      }

      const response = await logoutApi(request);
      
      clearAuthData();
      
      if (response.success) {
        console.log('Logout successful:', response.message);
      } else {
        console.warn('Logout warning:', response.message);
      }
      
      return response;
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при выходе из системы';
      console.error('Error during logout:', err);
      
      clearAuthData();
      
      return null;
    } finally {
      loading.value = false;
    }
  };

  const navigateToProfile = () => {
    router.push('/profile');
  };

  const clearError = () => {
    error.value = null;
  };

  const clearSessionData = () => {
    sessionData.value = null;
  };

  const clearAuthData = () => {
    authData.value = null;
    userProfile.value = null;
    isAuthorized.value = false;
    
    localStorage.removeItem(AUTH_TOKEN_KEY);
    localStorage.removeItem(AUTH_STATUS_KEY);
    localStorage.removeItem(AUTH_EXPIRES_KEY);
    localStorage.removeItem(USER_PROFILE_KEY);
    
    clearFavorites();
  };

  const getStoredToken = (): string | null => {
    return isTokenValid() ? localStorage.getItem(AUTH_TOKEN_KEY) : null;
  };

  return {
    loading,
    error,
    authData,
    sessionData,
    userProfile,
    isAuthorized,
    sendCode,
    authenticate,
    fetchProfile,
    updateProfile,
    logout,
    navigateToProfile,
    clearError,
    clearSessionData,
    clearAuthData,
    initFromStorage,
    isTokenValid,
    getStoredToken
  };
}; 