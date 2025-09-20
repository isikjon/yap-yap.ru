import { ref, computed, type Ref, type ComputedRef } from 'vue';
import { getUniversalProducts } from '@/shared/api/products';
import { adaptProductForCard } from '@/shared/utils/productAdapter';
import type { IUniversalProductsParams, IProduct, IPagination, IUcatsProduct } from '@/shared/types/product';

export const useCatalogFull = (
  ucatsParams?: Ref<{
    isUcatsRoute?: boolean;
    isStandardRoute?: boolean;
    catalogType?: string;
    group?: string;
  }> | ComputedRef<{
    isUcatsRoute?: boolean;
    isStandardRoute?: boolean;
    catalogType?: string;
    group?: string;
  }> | {
    isUcatsRoute?: boolean;
    isStandardRoute?: boolean;
    catalogType?: string;
    group?: string;
  }
) => {
  const products = ref<(IProduct | IUcatsProduct)[]>([]);
  const pagination = ref<IPagination | null>(null);
  const filters = ref<IUniversalProductsParams>({ limit: 8, page: 1 });
  const loading = ref(false);
  const error = ref<string | null>(null);
  
  const mode = ref<'loadMore' | 'pagination'>('loadMore');
  const loadedPagesCount = ref(1);

  const productCards = computed(() => {
    return products.value.map(product => {
      return adaptProductForCard(product as IProduct);
    });
  });

  const getCurrentUcatsParams = () => {
    if (!ucatsParams) return null;
    
    if ('value' in ucatsParams) {
      return ucatsParams.value;
    }
    
    return ucatsParams;
  };

  const loadProducts = async (params: IUniversalProductsParams = {}, append = false) => {
    console.log('loadProducts called with:', params);
    
    try {
      loading.value = true;
      error.value = null;
      
      const requestParams = { ...filters.value, ...params };
      
      if (products.value.length > 0 && !append) {
        const firstProduct = products.value[0];
        const isUcatsProduct = typeof firstProduct.id === 'string' && firstProduct.id.startsWith('ucats_');
        
        console.log('🔍 Detected product type from first product:', { 
          productId: firstProduct.id, 
          isUcatsProduct,
          categoryId: firstProduct.category_id 
        });
        
        if (isUcatsProduct) {
          if (!requestParams.catalog_type && typeof firstProduct.category_id === 'string') {
            requestParams.catalog_type = firstProduct.category_id;
            console.log('🔧 Auto-detected catalog_type:', requestParams.catalog_type);
          }
        }
      }
      
      const response = await getUniversalProducts(requestParams);
      
      if (response.success) {
        if (append) {
          products.value = [...products.value, ...response.data];
          loadedPagesCount.value++;
        } else {
          products.value = response.data;
          loadedPagesCount.value = 1;
        }
        
        pagination.value = response.pagination;
        filters.value = requestParams;
      } else {
        throw new Error('Ошибка загрузки товаров');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки товаров:', err);
    } finally {
      loading.value = false;
    }
  };

  const setCategory = (categoryId: number | string) => {
    console.log('setCategory called with:', categoryId);
    console.trace('setCategory call stack');
    
    mode.value = 'loadMore';
    loadedPagesCount.value = 1;
    
    let productParams: IUniversalProductsParams;
    
    const currentUcatsParams = getCurrentUcatsParams();
    
    console.log('🔄 setCategory called:', { 
      categoryId, 
      currentUcatsParams: JSON.stringify(currentUcatsParams, null, 2),
      hasProducts: products.value.length > 0,
      firstProduct: products.value[0]
    });
    
    if (currentUcatsParams?.isStandardRoute) {
      productParams = {
        category_id: categoryId,
        page: 1,
        limit: 8
      };
    }
    else if (currentUcatsParams?.isUcatsRoute && currentUcatsParams.catalogType) {
      console.log('✅ UCATS ROUTE DETECTED!');
      if (currentUcatsParams.group) {
        productParams = {
          catalog_type: currentUcatsParams.catalogType,
          group: currentUcatsParams.group,
          page: 1,
          limit: 8
        };
        console.log('📦 Using ucats with group:', productParams);
      } else {
        productParams = {
          catalog_type: currentUcatsParams.catalogType,
          page: 1,
          limit: 8
        };
        console.log('📦 Using ucats without group:', productParams);
      }
    }
    else if (products.value.length > 0) {
      console.log('🔍 AUTO-DETECTION by first product');
      const firstProduct = products.value[0];
      const isUcatsProduct = typeof firstProduct.id === 'string' && firstProduct.id.startsWith('ucats_');
      
      if (isUcatsProduct && typeof firstProduct.category_id === 'string') {
        productParams = {
          catalog_type: firstProduct.category_id,
          group: typeof categoryId === 'string' ? categoryId : undefined,
          page: 1,
          limit: 8
        };
        console.log('📦 Auto-detected ucats params:', productParams);
      } else {
        productParams = {
          category_id: categoryId,
          page: 1,
          limit: 8
        };
        console.log('📦 Using standard category:', productParams);
      }
    }
    else {
      console.log('⚠️ FALLBACK to standard category');
      productParams = {
        category_id: categoryId,
        page: 1,
        limit: 8
      };
      console.log('📦 Using standard category (no products):', productParams);
    }
    
    loadProducts({ 
      ...productParams,
      page: 1, 
      limit: 8 
    });
  };

  const setSearch = (search: string) => {
    if (search.length >= 3 || search.length === 0) {
      mode.value = 'loadMore';
      loadedPagesCount.value = 1;
      loadProducts({ search, page: 1, limit: 8 });
    }
  };

  const setFilters = (newFilters: Partial<IUniversalProductsParams>) => {
    mode.value = 'loadMore';
    loadedPagesCount.value = 1;
    loadProducts({ ...newFilters, page: 1, limit: 8 });
  };

  const setProducts = (newProducts: (IProduct | IUcatsProduct)[]) => {
    products.value = newProducts;
    loadedPagesCount.value = 1;
    
    pagination.value = {
      current_page: 1,
      total_pages: 1,
      has_next: false,
      has_prev: false,
      total_products: newProducts.length,
      per_page: newProducts.length,
      next_page: null,
      prev_page: null
    };
  };

  const loadMore = () => {
    if (pagination.value?.has_next) {
      mode.value = 'loadMore';
      const nextPage = pagination.value.current_page + 1;
      loadProducts({ page: nextPage, limit: 8 }, true);
    }
  };

  const goToPage = (page: number) => {
    mode.value = 'pagination';
    loadProducts({ page, limit: 8 });
  };

  const nextPage = () => {
    if (pagination.value?.has_next) {
      const nextPageNum = pagination.value.current_page + 1;
      goToPage(nextPageNum);
    }
  };

  const prevPage = () => {
    if (pagination.value?.has_prev) {
      const prevPageNum = pagination.value.current_page - 1;
      goToPage(prevPageNum);
    }
  };

  const canLoadMore = computed(() => {
    return mode.value === 'loadMore' && pagination.value?.has_next;
  });

  const displayPagination = computed(() => {
    if (!pagination.value) return null;
    
    if (mode.value === 'loadMore') {
      return {
        current_page: loadedPagesCount.value,
        total_pages: pagination.value.total_pages,
        has_prev: loadedPagesCount.value > 1,
        has_next: pagination.value.has_next
      };
    } else {
      return pagination.value;
    }
  });

  return {
    products,
    productCards,
    pagination,
    filters,
    loading,
    error,
    mode,
    loadedPagesCount,
    canLoadMore,
    displayPagination,
    loadProducts,
    setCategory,
    setSearch,
    setFilters,
    setProducts,
    loadMore,
    nextPage,
    prevPage,
    goToPage
  };
}; 