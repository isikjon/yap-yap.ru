import { apiClient } from './axiosConfig';
import type { 
  IProductsResponse, 
  IProductDetailedResponse, 
  IProductsParams,
  IUcatsProductsResponse,
  IUcatsProductsParams,
  IUniversalProductsParams,
  IUniversalProductsResponse,
  IProduct,
  IUcatsProduct,
  IUcatsProductResponse,
  IUcatsProductParams
} from '../types/product';

export const getDiscountProducts = async (page: number = 1, limit: number = 4): Promise<IProductsResponse> => {
  const response = await apiClient.get<IProductsResponse>('/', {
    params: {
      action: 'get_discount_products',
      page,
      limit
    }
  });

  return response.data;
}; 

export const getProducts = async (params: IProductsParams = {}): Promise<IProductsResponse> => {
  const response = await apiClient.get('/', { 
    params: {
      action: 'get_products',
      ...params
    }
  });
  
  return response.data;
};

export const getUcatsProducts = async (params: IUcatsProductsParams): Promise<IUcatsProductsResponse> => {
  try {
    const response = await apiClient.get<IUcatsProductsResponse>('/', {
      params: {
        action: 'get_ucats_products',
        ...params
      }
    });
    return response.data;
  } catch (error) {
    console.error('Error fetching UCats products:', error);
    // Возвращаем пустой ответ при ошибке
    return {
      success: false,
      data: [],
      pagination: {
        current_page: 1,
        total_pages: 0,
        total_products: 0,
        per_page: 20,
        has_next: false,
        has_prev: false,
        next_page: null,
        prev_page: null
      },
      filters: {
        catalog_type: params.catalog_type || '',
        group: params.group || '',
        search: params.search || '',
        manufacturer: params.manufacturer || '',
        article: params.article || ''
      }
    };
  }
};

export const getUniversalProducts = async (params: IUniversalProductsParams = {}): Promise<IUniversalProductsResponse> => {
  if (params.action === 'get_to_products') {
    const response = await apiClient.get('/', {
      params: {
        action: 'get_to_products',
        to_mark_id: params.to_mark_id,
        to_model_id: params.to_model_id,
        to_type_id: params.to_type_id,
        page: params.page || 1,
        limit: params.limit || 8
      }
    });
    
    return {
      success: response.data.success,
      data: response.data.data,
      pagination: response.data.pagination
    };
  } else if (params.catalog_type) {
    const ucatsParams: IUcatsProductsParams = {
      catalog_type: params.catalog_type,
      group: params.group,
      search: params.search,
      manufacturer: params.manufacturer,
      article: params.article,
      page: params.page,
      limit: params.limit,
      sort: params.sort
    };

    console.log('Using ucats API with params:', ucatsParams);
    const ucatsResponse = await getUcatsProducts(ucatsParams);
    
    return {
      success: ucatsResponse.success,
      data: ucatsResponse.data as IUcatsProduct[], 
      pagination: ucatsResponse.pagination
    };
  } 
  
  const { catalog_type, group, to_mark_id, to_model_id, to_type_id, action, ...standardParams } = params;
  console.log('Using standard API with params:', standardParams);
  const standardResponse = await getProducts(standardParams);
  
  return {
    success: standardResponse.success,
    data: standardResponse.data as IProduct[],
    pagination: standardResponse.pagination
  };
};

export const getProduct = async (id: number): Promise<IProductDetailedResponse> => {
  const response = await apiClient.get<IProductDetailedResponse>('/', {
    params: {
      action: 'get_product',
      id
    }
  });

  return response.data;
};

export const getUcatsProduct = async (params: IUcatsProductParams): Promise<IUcatsProductResponse> => {
  const requestParams: any = {
    action: 'get_ucats_product',
    id: params.id,
    catalog_type: params.catalog_type
  };
  
  if (params.group) {
    requestParams.group = params.group;
  }
  
  const response = await apiClient.get('/', {
    params: requestParams
  });
  
  return response.data;
};
