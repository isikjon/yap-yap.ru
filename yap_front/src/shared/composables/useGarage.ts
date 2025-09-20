import { ref, computed } from 'vue';
import { 
  getGarageCars, 
  addGarageCar, 
  updateGarageCar, 
  deleteGarageCar 
} from '../api';

import type { 
  ICar,
  IGetGarageCarsRequest,
  IGetGarageCarsResponse,
  IAddGarageCarRequest,
  IAddGarageCarResponse,
  IUpdateGarageCarRequest,
  IUpdateGarageCarResponse,
  IDeleteGarageCarRequest,
  IDeleteGarageCarResponse,
  ICarFormData,
  ICarSelectOptions,
  IToFormData
} from '../types';

const globalGarageState = {
  loading: ref(false),
  error: ref<string | null>(null),
  cars: ref<ICar[]>([]),
  selectedCar: ref<ICar | null>(null)
};

export const useGarage = () => {
  const loading = globalGarageState.loading;
  const error = globalGarageState.error;
  const cars = globalGarageState.cars;
  const selectedCar = globalGarageState.selectedCar;

  const AUTH_TOKEN_KEY = 'auth_token';
  const AUTH_EXPIRES_KEY = 'auth_expires';
  const AUTH_STATUS_KEY = 'auth_status';

  const hasCars = computed(() => cars.value.length > 0);
  const activeCars = computed(() => cars.value.filter(car => car.active === 1));
  const carsCount = computed(() => cars.value.length);

  const selectOptions: ICarSelectOptions = {
    fuelTypes: [
      { id: 'gas', name: 'Бензин' },
      { id: 'disel', name: 'Дизель' }
    ],
    wheelPositions: [
      { id: 'left', name: 'Левый руль' },
      { id: 'right', name: 'Правый руль' }
    ],
    transmissionTypes: [
      { id: 'akpp', name: 'АКПП' },
      { id: 'mkpp', name: 'МКПП' },
      { id: 'robot', name: 'Робот' }
    ],
    bodyTypes: [
      { id: 'sedan', name: 'Седан' },
      { id: 'hatchback', name: 'Хэтчбек' },
      { id: 'wagon', name: 'Универсал' },
      { id: 'suv', name: 'Кроссовер' },
      { id: 'coupe', name: 'Купе' },
      { id: 'convertible', name: 'Кабриолет' }
    ],
    engineValues: [
      { id: '1.0', name: '1.0л' },
      { id: '1.2', name: '1.2л' },
      { id: '1.4', name: '1.4л' },
      { id: '1.6', name: '1.6л' },
      { id: '1.8', name: '1.8л' },
      { id: '2.0', name: '2.0л' },
      { id: '2.5', name: '2.5л' },
      { id: '3.0', name: '3.0л' },
      { id: '3.5', name: '3.5л' },
      { id: '4.0', name: '4.0л' }
    ],
    brands: [
      { id: 'toyota', name: 'Toyota' },
      { id: 'honda', name: 'Honda' },
      { id: 'bmw', name: 'BMW' },
      { id: 'mercedes', name: 'Mercedes-Benz' },
      { id: 'audi', name: 'Audi' },
      { id: 'volkswagen', name: 'Volkswagen' },
      { id: 'ford', name: 'Ford' },
      { id: 'chevrolet', name: 'Chevrolet' },
      { id: 'nissan', name: 'Nissan' },
      { id: 'hyundai', name: 'Hyundai' },
      { id: 'kia', name: 'Kia' },
      { id: 'mazda', name: 'Mazda' },
      { id: 'subaru', name: 'Subaru' },
      { id: 'mitsubishi', name: 'Mitsubishi' },
      { id: 'lexus', name: 'Lexus' },
      { id: 'infiniti', name: 'Infiniti' },
      { id: 'acura', name: 'Acura' },
      { id: 'volvo', name: 'Volvo' },
      { id: 'jaguar', name: 'Jaguar' },
      { id: 'land_rover', name: 'Land Rover' }
    ]
  };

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

  const fetchGarageCars = async (): Promise<IGetGarageCarsResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IGetGarageCarsRequest = {};
      
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (token && isTokenValid()) {
        request.session_token = token;
      }

      const response = await getGarageCars(request);
      
      if (response.success) {
        cars.value = response.cars;
        return response;
      } else {
        error.value = response.error || response.message || 'Ошибка при получении списка автомобилей';
        cars.value = [];
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении списка автомобилей';
      console.error('Error fetching garage cars:', err);
      cars.value = [];
      return null;
    } finally {
      loading.value = false;
    }
  };

  const addCar = async (carData: Omit<IAddGarageCarRequest, 'session_token'>): Promise<IAddGarageCarResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IAddGarageCarRequest = {
        ...carData
      };
      
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (token && isTokenValid()) {
        request.session_token = token;
      }

      const response = await addGarageCar(request);
      
      if (response.success) {
        await fetchGarageCars();
        
        return response;
      } else {
        error.value = response.error || response.message || 'Ошибка при добавлении автомобиля';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при добавлении автомобиля';
      console.error('Error adding car:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const updateCar = async (carData: Omit<IUpdateGarageCarRequest, 'session_token'>): Promise<IUpdateGarageCarResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IUpdateGarageCarRequest = {
        ...carData
      };
      
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (token && isTokenValid()) {
        request.session_token = token;
      }

      const response = await updateGarageCar(request);
      
      if (response.success) {
        await fetchGarageCars();
        
        return response;
      } else {
        error.value = response.error || response.message || 'Ошибка при обновлении автомобиля';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при обновлении автомобиля';
      console.error('Error updating car:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const updateCarWithoutRefresh = async (carData: Omit<IUpdateGarageCarRequest, 'session_token'>): Promise<IUpdateGarageCarResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IUpdateGarageCarRequest = {
        ...carData
      };
      
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (token && isTokenValid()) {
        request.session_token = token;
      }

      const response = await updateGarageCar(request);
      
      if (response.success) {
        return response;
      } else {
        error.value = response.error || response.message || 'Ошибка при обновлении автомобиля';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при обновлении автомобиля';
      console.error('Error updating car:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const deleteCar = async (carId: number): Promise<IDeleteGarageCarResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const request: IDeleteGarageCarRequest = {
        car_id: carId
      };
      
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (token && isTokenValid()) {
        request.session_token = token;
      }

      const response = await deleteGarageCar(request);
      
      if (response.success) {
        await fetchGarageCars();
        
        if (selectedCar.value && selectedCar.value.id === carId) {
          selectedCar.value = null;
        }
        
        return response;
      } else {
        error.value = response.error || response.message || 'Ошибка при удалении автомобиля';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при удалении автомобиля';
      console.error('Error deleting car:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const findCarById = (carId: number): ICar | undefined => {
    return cars.value.find(car => car.id === carId);
  };

  const selectCar = (car: ICar | null) => {
    selectedCar.value = car;
  };

  const carToFormData = (car: ICar): ICarFormData => {
    return {
      caption: car.caption || '',
      marka: car.marka || '',
      model: car.model || '',
      year: car.year?.toString() || '',
      body_type: car.body_type || '',
      engine_value: car.engine_value || '',
      fuel_type: car.fuel_type || '',
      vin: car.vin || '',
      frame: car.frame || '',
      color: car.color || '',
      country: car.country || '',
      wheel: car.wheel || '',
      transmission: car.transmission || '',
      note: car.note || ''
    };
  };

  const formDataToCar = (formData: ICarFormData, toData?: Partial<IToFormData>): Omit<IAddGarageCarRequest, 'session_token'> => {
    const result: Omit<IAddGarageCarRequest, 'session_token'> = {
      caption: formData.caption
    };

    if (formData.marka.trim()) result.marka = formData.marka.trim();
    if (formData.model.trim()) result.model = formData.model.trim();
    if (formData.year.trim()) {
      const year = parseInt(formData.year.trim(), 10);
      if (!isNaN(year) && year > 1900 && year <= new Date().getFullYear() + 1) {
        result.year = year;
      }
    }
    if (formData.body_type.trim()) result.body_type = formData.body_type.trim();
    if (formData.engine_value.trim()) result.engine_value = formData.engine_value.trim();
    if (formData.fuel_type.trim()) result.fuel_type = formData.fuel_type.trim() as 'gas' | 'disel';
    if (formData.vin.trim()) result.vin = formData.vin.trim();
    if (formData.frame.trim()) result.frame = formData.frame.trim();
    if (formData.color.trim()) result.color = formData.color.trim();
    if (formData.country.trim()) result.country = formData.country.trim();
    if (formData.wheel.trim()) result.wheel = formData.wheel.trim() as 'left' | 'right';
    if (formData.transmission.trim()) result.transmission = formData.transmission.trim() as 'akpp' | 'mkpp' | 'robot';
    if (formData.note.trim()) result.note = formData.note.trim();

    if (toData) {
      if (toData.to_mark && toData.to_mark.trim()) {
        const markId = parseInt(toData.to_mark.trim(), 10);
        if (!isNaN(markId)) result.to_mark = markId;
      }
      if (toData.to_model && toData.to_model.trim()) {
        const modelId = parseInt(toData.to_model.trim(), 10);
        if (!isNaN(modelId)) result.to_model = modelId;
      }
      if (toData.to_model_types && toData.to_model_types.trim()) {
        const modelTypeId = parseInt(toData.to_model_types.trim(), 10);
        if (!isNaN(modelTypeId)) result.to_model_types = modelTypeId;
      }
    }

    return result;
  };

  const validateFormData = (formData: ICarFormData): string | null => {
    if (!formData.caption.trim()) {
      return 'Название автомобиля обязательно для заполнения';
    }
    
    if (formData.year.trim()) {
      const year = parseInt(formData.year.trim(), 10);
      if (isNaN(year)) {
        return 'Год выпуска должен быть числом';
      }
      if (year < 1900 || year > new Date().getFullYear() + 1) {
        return `Год выпуска должен быть между 1900 и ${new Date().getFullYear() + 1}`;
      }
    }
    
    return null;
  };

  const clearError = () => {
    error.value = null;
  };

  const clearCars = () => {
    cars.value = [];
    selectedCar.value = null;
    error.value = null;
  };

  const forceRefreshGarage = async () => {
    cars.value = [];
    
    const result = await fetchGarageCars();
    
    if (!result) {
      setTimeout(async () => {
        await fetchGarageCars();
      }, 1000);
    }
    
    return result;
  };

  return {
    loading,
    error,
    cars,
    selectedCar,
    
    hasCars,
    activeCars,
    carsCount,
    
    selectOptions,
    
    fetchGarageCars,
    addCar,
    updateCar,
    updateCarWithoutRefresh,
    deleteCar,
    findCarById,
    selectCar,
    carToFormData,
    formDataToCar,
    validateFormData,
    clearError,
    clearCars,
    forceRefreshGarage,
    isTokenValid
  };
}; 