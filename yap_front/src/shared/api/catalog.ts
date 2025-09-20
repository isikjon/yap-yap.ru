import type { ICatalogResponse, IUcatsCatalogResponse } from '../types/catalog';
import { API_CONFIG } from '../config';
import { apiClient } from './axiosConfig';
import { catalogAdapter } from '../utils/catalogAdapter';

export const getCatalog = async (): Promise<ICatalogResponse> => {
  try {
    const response = await apiClient.get<ICatalogResponse | IUcatsCatalogResponse>(API_CONFIG.ENDPOINTS.CATALOG);
    
    if (response.data.success && response.data.data.length > 0) {
      const firstItem = response.data.data[0];
      
      if (catalogAdapter.isUcatsFormat(firstItem)) {
        const ucatsResponse = response.data as IUcatsCatalogResponse;
        const adaptedData = catalogAdapter.adaptUcatsCatalog(ucatsResponse.data);
        
        return {
          success: ucatsResponse.success,
          data: adaptedData,
          total: ucatsResponse.total
        };
      }
    }
    
    return response.data as ICatalogResponse;
  } catch (error) {
    console.error('Ошибка при загрузке каталога:', error);
    throw error;
  }
};

export const getStandardCatalog = async (): Promise<ICatalogResponse> => {
  try {
    const response = await apiClient.get<ICatalogResponse>('/?action=get_catalog');
    return response.data;
  } catch (error) {
    console.error('Ошибка при загрузке стандартного каталога:', error);
    throw error;
  }
};

export const getUcatsCatalog = async (): Promise<ICatalogResponse> => {
  try {
    const response = await apiClient.get<IUcatsCatalogResponse>('/?action=get_ucats_catalog');
    const adaptedData = catalogAdapter.adaptUcatsCatalog(response.data.data);
    
    return {
      success: response.data.success,
      data: adaptedData,
      total: response.data.total
    };
  } catch (error) {
    console.error('Ошибка при загрузке ucats каталога:', error);
    throw error;
  }
}; 

export const getToCatalog = async (params: import('../types/catalog').IToCatalogParams = {}): Promise<import('../types/catalog').IToCatalogResponse> => {
  try {
    const queryParams: Record<string, any> = {
      action: 'get_to_catalog'
    };

    if (params.mark_id) queryParams.mark_id = params.mark_id;
    if (params.model_id) queryParams.model_id = params.model_id;
    if (params.include_models !== undefined) queryParams.include_models = params.include_models;
    if (params.include_types !== undefined) queryParams.include_types = params.include_types;

    const response = await apiClient.get<import('../types/catalog').IToCatalogResponse>('/', {
      params: queryParams
    });

    return response.data;
  } catch (error) {
    console.error('Ошибка при загрузке каталога ТО:', error);
    throw error;
  }
};

export const getToProducts = async (params: import('../types/catalog').IToProductsParams): Promise<import('../types/catalog').IToProductsResponse> => {
  try {
    const queryParams: Record<string, any> = {
      action: 'get_to_products',
      to_mark_id: params.to_mark_id,
      to_model_id: params.to_model_id,
      to_type_id: params.to_type_id,
      page: params.page || 1,
      limit: params.limit || 8
    };

    if (params.search) queryParams.search = params.search;
    if (params.article) queryParams.article = params.article;
    if (params.manufacturer) queryParams.manufacturer = params.manufacturer;

    const response = await apiClient.get<import('../types/catalog').IToProductsResponse>('/', {
      params: queryParams
    });

    return response.data;
  } catch (error) {
    console.error('Ошибка при загрузке товаров ТО:', error);
    throw error;
  }
}; 

export const getStandardProducts = async (categoryId: number | string, page: number = 1, limit: number = 8): Promise<any> => {
  try {
    const response = await apiClient.get('/', {
      params: {
        action: 'get_products',
        category_id: categoryId,
        page,
        limit
      }
    });
    
    return response.data;
  } catch (error) {
    console.error('Ошибка при загрузке стандартных продуктов:', error);
    throw error;
  }
};

export const getUcatsProducts = async (categoryId: number | string, page: number = 1, limit: number = 8): Promise<any> => {
  try {
    const response = await apiClient.get('/', {
      params: {
        action: 'get_ucats_products',
        category_id: categoryId,
        page,
        limit
      }
    });
    
    return response.data;
  } catch (error) {
    console.error('Ошибка при загрузке UCats продуктов:', error);
    throw error;
  }
}; 