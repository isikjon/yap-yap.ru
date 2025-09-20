import { ref, computed, onMounted, onUnmounted } from 'vue';
import { getProfile, updateProfile as updateProfileApi } from '../api';
import type { 
  IGetProfileRequest,
  IGetProfileResponse,
  IUserProfile,
  IUpdateProfileRequest,
  IUpdateProfileResponse
} from '../types';

export const useProfile = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const userProfile = ref<IUserProfile | null>(null);
  const isAuthorized = ref(false);

  const AUTH_TOKEN_KEY = 'auth_token';
  const AUTH_STATUS_KEY = 'auth_status';
  const AUTH_EXPIRES_KEY = 'auth_expires';
  const USER_PROFILE_KEY = 'user_profile';

  const userName = computed(() => {
    if (!userProfile.value) return '';
    const { name, surname, patronymic } = userProfile.value;
    return [name, surname, patronymic].filter(Boolean).join(' ');
  });

  const shortUserName = computed(() => {
    if (!userProfile.value) return '';
    const { name, surname } = userProfile.value;
    return [name, surname].filter(Boolean).join(' ');
  });

  const isEmailConfirmed = computed(() => {
    return userProfile.value?.email_confirmed === 1;
  });

  const isPhoneConfirmed = computed(() => {
    return userProfile.value?.phone_confirmed === 1;
  });

  const registrationDate = computed(() => {
    if (!userProfile.value?.time_registered) return null;
    return new Date(userProfile.value.time_registered * 1000);
  });

  const lastVisitDate = computed(() => {
    if (!userProfile.value?.time_last_visit) return null;
    return new Date(userProfile.value.time_last_visit * 1000);
  });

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

  const clearProfile = () => {
    userProfile.value = null;
    isAuthorized.value = false;
    error.value = null;
    
    localStorage.removeItem(USER_PROFILE_KEY);
    localStorage.removeItem(AUTH_TOKEN_KEY);
    localStorage.removeItem(AUTH_STATUS_KEY);
    localStorage.removeItem(AUTH_EXPIRES_KEY);
  };

  const clearError = () => {
    error.value = null;
  };

  const getSessionTokenFromStorage = (): string | null => {
    return isTokenValid() ? localStorage.getItem(AUTH_TOKEN_KEY) : null;
  };

  const initFromStorage = () => {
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
    } else {
      clearProfile();
    }
  };

  const initProfile = async (): Promise<void> => {
    const sessionToken = getSessionTokenFromStorage();
    if (sessionToken) {
      await fetchProfile(sessionToken);
    } else {
      initFromStorage();
    }
  };

  const handleProfileUpdate = (event: CustomEvent) => {
    const updatedProfile = event.detail as IUserProfile;
    userProfile.value = updatedProfile;
    isAuthorized.value = true;
    
    localStorage.setItem(USER_PROFILE_KEY, JSON.stringify(updatedProfile));
  };

  onMounted(() => {
    window.addEventListener('profile-updated', handleProfileUpdate as EventListener);
  });

  onUnmounted(() => {
    window.removeEventListener('profile-updated', handleProfileUpdate as EventListener);
  });

  return {
    loading,
    error,
    userProfile,
    isAuthorized,
    userName,
    shortUserName,
    isEmailConfirmed,
    isPhoneConfirmed,
    registrationDate,
    lastVisitDate,
    fetchProfile,
    updateProfile,
    clearProfile,
    clearError,
    getSessionTokenFromStorage,
    initProfile,
    initFromStorage,
    isTokenValid
  };
}; 