import { ref, computed } from 'vue';
import { getToCatalog, getToProducts } from '@/shared/api/catalog';
import { apiClient } from '@/shared/api/axiosConfig';
import type { 
  IToCatalogMark, 
  IToCatalogModel, 
  IToCatalogModelType,
  IToProduct,
  IToCatalogParams,
  IToProductsParams
} from '@/shared/types/catalog';

export const useToCatalog = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const marks = ref<IToCatalogMark[]>([]);
  const selectedMark = ref<IToCatalogMark | null>(null);
  const selectedModel = ref<IToCatalogModel | null>(null);
  const selectedModelType = ref<IToCatalogModelType | null>(null);
  const products = ref<IToProduct[]>([]);
  const productsLoading = ref(false);
  const productsPagination = ref<any>(null);

  const models = computed(() => {
    return selectedMark.value?.models || [];
  });

  const modelTypes = computed(() => {
    return selectedModel.value?.model_types || [];
  });

  const loadMarks = async () => {
    try {
      loading.value = true;
      error.value = null;
      
      const response = await apiClient.get('/?action=get_ucats_catalog');
      const data = response.data;
      
      if (data.success) {
        const toCatalog = data.data.find((item: any) => 
          item.ucats_type === 'to' && item.published
        );
        
        if (toCatalog && toCatalog.subcategories) {
          marks.value = toCatalog.subcategories.map((mark: any) => ({
            ...mark,
            to_mark_id: mark.to_mark_id || mark.id.replace('to_mark_', '')
          }));
        } else {
          throw new Error('Каталог ТО не найден');
        }
      } else {
        throw new Error(data.error || 'Не удалось загрузить марки');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки марок ТО:', err);
    } finally {
      loading.value = false;
    }
  };

  const selectMark = async (mark: IToCatalogMark) => {
    try {
      loading.value = true;
      error.value = null;
      selectedModel.value = null;
      selectedModelType.value = null;
      products.value = [];
      
      console.log('Выбрана марка:', mark);
      
      const markId = mark.to_mark_id || mark.id.replace('to_mark_', '');
      console.log('Запрашиваем модели для марки ID:', markId);
      
      const params: IToCatalogParams = {
        mark_id: markId,
        include_types: false
      };
      
      const response = await getToCatalog(params);
      console.log('Ответ сервера для моделей:', response);
      
      if (response.success && response.data.length > 0) {
        const markWithModels = response.data[0];
        console.log('Модели найдены:', markWithModels);
        if (markWithModels.models) {
          selectedMark.value = { ...mark, models: markWithModels.models };
        } else {
          selectedMark.value = mark;
        }
      } else {
        throw new Error(response.error || 'Не удалось загрузить модели');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки моделей ТО:', err);
    } finally {
      loading.value = false;
    }
  };

  const selectModel = async (model: IToCatalogModel) => {
    try {
      loading.value = true;
      error.value = null;
      selectedModel.value = model;
      selectedModelType.value = null;
      products.value = [];
      
      if (!selectedMark.value) {
        throw new Error('Марка не выбрана');
      }
      
      const markId = selectedMark.value.to_mark_id || selectedMark.value.id.replace('to_mark_', '');
      const modelId = model.to_model_id || model.id.replace('to_model_', '');
      
      const params: IToCatalogParams = {
        mark_id: markId,
        model_id: modelId,
        include_models: false
      };
      
      const response = await getToCatalog(params);
      
      if (response.success && response.data.length > 0) {
        const markData = response.data[0];
        if (markData.models && markData.models.length > 0) {
          const modelWithTypes = markData.models[0];
          if (modelWithTypes.model_types) {
            selectedModel.value = { ...model, model_types: modelWithTypes.model_types };
          }
        }
      } else {
        throw new Error(response.error || 'Не удалось загрузить комплектации');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки комплектаций ТО:', err);
    } finally {
      loading.value = false;
    }
  };

  const selectModelType = async (modelType: IToCatalogModelType) => {
    try {
      productsLoading.value = true;
      error.value = null;
      selectedModelType.value = modelType;
      
      if (!selectedMark.value || !selectedModel.value) {
        throw new Error('Марка или модель не выбрана');
      }
      
      const markId = selectedMark.value.to_mark_id || selectedMark.value.id.replace('to_mark_', '');
      const modelId = selectedModel.value.to_model_id || selectedModel.value.id.replace('to_model_', '');
      const typeId = modelType.to_type_id || modelType.id.replace('to_type_', '');
      
      const params: IToProductsParams = {
        to_mark_id: markId,
        to_model_id: modelId,
        to_type_id: typeId,
        page: 1,
        limit: 20
      };
      
      const response = await getToProducts(params);
      
      if (response.success) {
        products.value = response.data;
        productsPagination.value = response.pagination;
      } else {
        throw new Error(response.error || 'Не удалось загрузить товары');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки товаров ТО:', err);
    } finally {
      productsLoading.value = false;
    }
  };

  const loadMoreProducts = async (page: number) => {
    if (!selectedMark.value || !selectedModel.value || !selectedModelType.value) {
      return;
    }
    
    try {
      productsLoading.value = true;
      error.value = null;
      
      const markId = selectedMark.value.to_mark_id || selectedMark.value.id.replace('to_mark_', '');
      const modelId = selectedModel.value.to_model_id || selectedModel.value.id.replace('to_model_', '');
      const typeId = selectedModelType.value.to_type_id || selectedModelType.value.id.replace('to_type_', '');
      
      const params: IToProductsParams = {
        to_mark_id: markId,
        to_model_id: modelId,
        to_type_id: typeId,
        page,
        limit: 20
      };
      
      const response = await getToProducts(params);
      
      if (response.success) {
        if (page === 1) {
          products.value = response.data;
        } else {
          products.value.push(...response.data);
        }
        productsPagination.value = response.pagination;
      } else {
        throw new Error(response.error || 'Не удалось загрузить товары');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки товаров ТО:', err);
    } finally {
      productsLoading.value = false;
    }
  };

  const resetSelection = () => {
    selectedMark.value = null;
    selectedModel.value = null;
    selectedModelType.value = null;
    products.value = [];
    productsPagination.value = null;
    error.value = null;
  };

  const goBack = () => {
    if (selectedModelType.value) {
      selectedModelType.value = null;
      products.value = [];
      productsPagination.value = null;
    } else if (selectedModel.value) {
      selectedModel.value = null;
    } else if (selectedMark.value) {
      selectedMark.value = null;
    }
  };

  return {
    loading,
    error,
    marks,
    selectedMark,
    selectedModel,
    selectedModelType,
    products,
    productsLoading,
    productsPagination,
    
    models,
    modelTypes,
    
    loadMarks,
    selectMark,
    selectModel,
    selectModelType,
    loadMoreProducts,
    resetSelection,
    goBack
  };
}; 