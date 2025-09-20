import { ref, computed } from 'vue';
import { getObtainingModes, setObtainingMode } from '../api';
import { useGuestSession } from './useGuestSession';
import type { IObtainingModesResponse, IObtainingMode, IOffice, ISetObtainingModeRequest } from '../types';

const deliveryData = ref<IObtainingModesResponse | null>(null);
const loading = ref(false);
const error = ref<string | null>(null);
const selectedModeId = ref<number | null>(null);
const selectedOfficeId = ref<number | null>(null);

export function useDeliveryModes() {
  const getSessionToken = async (): Promise<string | null> => {
    const AUTH_TOKEN_KEY = 'auth_token';
    const AUTH_EXPIRES_KEY = 'auth_expires';
    const AUTH_STATUS_KEY = 'auth_status';
    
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

    if (isTokenValid()) {
      return localStorage.getItem(AUTH_TOKEN_KEY);
    } else {
      const { ensureValidSession } = useGuestSession();
      const session = await ensureValidSession();
      return session?.session_token || null;
    }
  };

  const obtainingModes = computed((): IObtainingMode[] => {
    return deliveryData.value?.obtaining_modes || [];
  });

  const offices = computed((): IOffice[] => {
    return deliveryData.value?.offices || [];
  });

  const availableModes = computed((): IObtainingMode[] => {
    return obtainingModes.value.filter(mode => mode.available);
  });

  const selectedMode = computed((): IObtainingMode | null => {
    if (!selectedModeId.value) return null;
    return obtainingModes.value.find(mode => mode.id === selectedModeId.value) || null;
  });

  const selectedOffice = computed((): IOffice | null => {
    if (!selectedOfficeId.value) return null;
    return offices.value.find(office => office.id === selectedOfficeId.value) || null;
  });

  const currentMode = computed((): IObtainingMode | null => {
    return deliveryData.value?.current_mode || null;
  });

  const fetchDeliveryModes = async () => {
    loading.value = true;
    error.value = null;

    try {
      const response = await getObtainingModes();
      
      if (response.success) {
        deliveryData.value = response;
        console.log('Delivery data loaded:', {
          modes: response.obtaining_modes,
          offices: response.offices,
          currentMode: response.current_mode
        });
        
        if (response.current_mode) {
          selectedModeId.value = response.current_mode.id;
          console.log('Set selectedModeId from current_mode:', response.current_mode.id);
        } else if (response.obtaining_modes.length > 0) {
          const firstAvailable = response.obtaining_modes.find(mode => mode.available);
          if (firstAvailable) {
            selectedModeId.value = firstAvailable.id;
            console.log('Set selectedModeId from first available mode:', firstAvailable.id);
          }
        }
      } else {
        error.value = 'Не удалось загрузить способы доставки';
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при загрузке способов доставки';
      console.error('Error fetching delivery modes:', err);
    } finally {
      loading.value = false;
    }
  };

  const selectMode = (modeId: number) => {
    console.log('selectMode called with:', modeId);
    selectedModeId.value = modeId;
    selectedOfficeId.value = null;
    console.log('selectedModeId set to:', selectedModeId.value);
    console.log('selectedOfficeId reset to null');
  };

  const selectOffice = (officeId: number) => {
    console.log('selectOffice called with:', officeId);
    selectedOfficeId.value = officeId;
    console.log('selectedOfficeId set to:', selectedOfficeId.value);
  };

  const isPickupMode = computed((): boolean => {
    return selectedMode.value?.handler === 'pickup' || false;
  });

  const isDeliveryMode = computed((): boolean => {
    return selectedMode.value?.handler === 'delivery' || false;
  });

  const confirmSelection = async (deliveryAddress?: string, additionalParams?: Record<string, any>) => {
    if (!selectedModeId.value) {
      throw new Error('Не выбран способ получения');
    }

    loading.value = true;
    error.value = null;

    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        throw new Error('Не удалось получить токен сессии');
      }

      const request: ISetObtainingModeRequest = {
        obtaining_mode: selectedModeId.value,
        session_token: sessionToken
      };

      console.log('Before request preparation:', {
        selectedModeId: selectedModeId.value,
        selectedMode: selectedMode.value,
        isPickupMode: isPickupMode.value,
        isDeliveryMode: isDeliveryMode.value,
        selectedOfficeId: selectedOfficeId.value,
        deliveryAddress: deliveryAddress,
        additionalParams: additionalParams
      });

      if (selectedOfficeId.value) {
        request.office_id = selectedOfficeId.value;
        console.log('Added office_id to request:', selectedOfficeId.value);
        console.log('Mode handler:', selectedMode.value?.handler);
        console.log('isPickupMode:', isPickupMode.value);
      }

      if (deliveryAddress?.trim()) {
        request.delivery_address = deliveryAddress.trim();
        console.log('Added delivery_address to request:', deliveryAddress.trim());
        console.log('Mode handler:', selectedMode.value?.handler);
        console.log('isPickupMode:', isPickupMode.value);
      }

      if (additionalParams) {
        request.additional_params = {
          ...request.additional_params,
          ...additionalParams
        };
        console.log('Added additional params to request:', additionalParams);
      }

      console.log('Final request being sent:', request);

      const response = await setObtainingMode(request);

      console.log('Obtaining mode response:', response);

      if (!response.success) {
        throw new Error(response.message || 'Не удалось установить способ получения');
      }

      return response;
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при установке способа получения';
      console.error('Error setting obtaining mode:', err);
      throw err;
    } finally {
      loading.value = false;
    }
  };

  return {
    deliveryData,
    loading,
    error,
    obtainingModes,
    offices,
    availableModes,
    selectedMode,
    selectedOffice,
    currentMode,
    selectedModeId,
    selectedOfficeId,
    
    isPickupMode,
    isDeliveryMode,

    fetchDeliveryModes,
    selectMode,
    selectOffice,
    confirmSelection
  };
}

export function getDeliveryState() {
  return {
    selectedModeId: selectedModeId.value,
    selectedOfficeId: selectedOfficeId.value
  };
} 