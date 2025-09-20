import { ref, computed } from 'vue';
import { 
  getToMarks, 
  getToModels, 
  getToModelTypes, 
  updateCarToLink 
} from '../api';
import type { 
  IToMark,
  IToModel,
  IToModelType,
  IGetToMarksResponse,
  IGetToModelsRequest,
  IGetToModelsResponse,
  IGetToModelTypesRequest,
  IGetToModelTypesResponse,
  IUpdateCarToLinkRequest,
  IUpdateCarToLinkResponse,
  IToFormData
} from '../types';

export const useToService = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  
  const toMarks = ref<IToMark[]>([]);
  const toModels = ref<IToModel[]>([]);
  const toModelTypes = ref<IToModelType[]>([]);
  
  const selectedMarkId = ref<number | null>(null);
  const selectedModelId = ref<number | null>(null);
  const selectedModelTypeId = ref<number | null>(null);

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

  const markOptions = computed(() => 
    toMarks.value.map(mark => ({ id: mark.id.toString(), name: mark.name }))
  );

  const modelOptions = computed(() => 
    toModels.value.map(model => ({ 
      id: model.id.toString(), 
      name: model.display_name || model.name 
    }))
  );

  const modelTypeOptions = computed(() => 
    toModelTypes.value.map(type => ({ 
      id: type.id.toString(), 
      name: type.display_name || type.name 
    }))
  );

  const fetchToMarks = async (): Promise<IGetToMarksResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const response = await getToMarks();
      
      if (response.success) {
        toMarks.value = response.marks;
        return response;
      } else {
        error.value = response.error || 'Ошибка при получении списка марок';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении списка марок';
      console.error('Error fetching TO marks:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const fetchToModels = async (markId: number): Promise<IGetToModelsResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IGetToModelsRequest = { to_mark: markId };
      const response = await getToModels(request);
      
      if (response.success) {
        toModels.value = response.models;
        selectedMarkId.value = markId;
        selectedModelId.value = null;
        selectedModelTypeId.value = null;
        toModelTypes.value = [];
        return response;
      } else {
        error.value = response.error || 'Ошибка при получении списка моделей';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении списка моделей';
      console.error('Error fetching TO models:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const fetchToModelTypes = async (modelId: number): Promise<IGetToModelTypesResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IGetToModelTypesRequest = { to_model: modelId };
      const response = await getToModelTypes(request);
      
      if (response.success) {
        toModelTypes.value = response.model_types;
        selectedModelId.value = modelId;
        selectedModelTypeId.value = null;
        return response;
      } else {
        error.value = response.error || 'Ошибка при получении списка комплектаций';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении списка комплектаций';
      console.error('Error fetching TO model types:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const updateCarToService = async (carId: number, toData: Partial<IToFormData>): Promise<IUpdateCarToLinkResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IUpdateCarToLinkRequest = {
        car_id: carId
      };
      
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (token && isTokenValid()) {
        request.session_token = token;
      }

      if (toData.to_mark && toData.to_mark.trim()) {
        request.to_mark = parseInt(toData.to_mark, 10);
      }
      if (toData.to_model && toData.to_model.trim()) {
        request.to_model = parseInt(toData.to_model, 10);
      }
      if (toData.to_model_types && toData.to_model_types.trim()) {
        request.to_model_types = parseInt(toData.to_model_types, 10);
      }

      const response = await updateCarToLink(request);
      
      if (response.success) {
        return response;
      } else {
        error.value = response.error || 'Ошибка при обновлении привязки к каталогу ТО';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при обновлении привязки к каталогу ТО';
      console.error('Error updating car TO link:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const resetModels = () => {
    toModels.value = [];
    selectedModelId.value = null;
    resetModelTypes();
  };

  const resetModelTypes = () => {
    toModelTypes.value = [];
    selectedModelTypeId.value = null;
  };

  const clearError = () => {
    error.value = null;
  };

  const clearToData = () => {
    toMarks.value = [];
    toModels.value = [];
    toModelTypes.value = [];
    selectedMarkId.value = null;
    selectedModelId.value = null;
    selectedModelTypeId.value = null;
    error.value = null;
  };

  return {
    loading,
    error,
    toMarks,
    toModels,
    toModelTypes,
    selectedMarkId,
    selectedModelId,
    selectedModelTypeId,
    
    markOptions,
    modelOptions,
    modelTypeOptions,
    
    fetchToMarks,
    fetchToModels,
    fetchToModelTypes,
    updateCarToService,
    resetModels,
    resetModelTypes,
    clearError,
    clearToData,
    isTokenValid
  };
}; 