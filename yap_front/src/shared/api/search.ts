import { apiClient } from './axiosConfig';
import { getProducts, getUcatsProducts } from './products';
import type { 
  IProduct
} from '../types/product';

export interface ISearchResult {
  id: string | number;
  name: string;
  article: string;
  manufacturer: string;
  source: 'catalog' | 'docpart' | 'ucats' | 'additional';
  url: string;
}

export interface IUniversalSearchResponse {
  success: boolean;
  results: ISearchResult[];
  total: number;
  page?: number;
  pages?: number;
}

export interface IUniversalSearchParams {
  query: string;
  limit?: number;
  page?: number;
}

// Поиск по основному каталогу
const searchCatalog = async (query: string, limit: number = 10): Promise<ISearchResult[]> => {
  try {
    console.log(`🔍 [CATALOG] Поиск по запросу: "${query}"`);
    
        // Пробуем несколько раз для лучшего покрытия
    const attempts = 3;
    let allResults: any[] = [];
    
    for (let i = 0; i < attempts; i++) {
      try {
        const response = await getProducts({
          search: query.toLowerCase(),
          limit: Math.ceil(limit / attempts),
          page: i + 1
        });
        
        if (response.success && response.data && Array.isArray(response.data)) {
          allResults.push(...response.data);
        }
      } catch (error) {
        continue; // Пропускаем ошибки
      }
    }
    
    if (allResults.length === 0) {
      // Fallback на основной поиск
      const response = await getProducts({
        search: query.toLowerCase(),
        limit,
        page: 1
      });
      
      if (!response.success || !response.data) return [];
      allResults = response.data;
    }
    
    // Убираем дубликаты
    const uniqueResults = allResults.filter((item, index, self) => 
      index === self.findIndex(t => t.id === item.id)
    );
    
    const results = uniqueResults.slice(0, limit).map((product: IProduct) => ({
      id: product.id,
      name: product.name,
      article: product.article,
      manufacturer: product.manufacturer,
      source: 'catalog' as const,
      url: `/product/${product.id}`
    }));
    
    console.log(`✅ [CATALOG] Найдено товаров:`, results.length);
    return results;
  } catch (error) {
    console.error('❌ [CATALOG] Общая ошибка поиска по каталогу:', error);
    return [];
  }
};

// Поиск по Docpart (используем существующий API)
const searchDocpart = async (query: string, limit: number = 10): Promise<ISearchResult[]> => {
  try {
    console.log(`🔍 [DOCPART] Поиск по запросу: "${query}"`);
    
        const response = await apiClient.get('/content/shop/docpart/ajax_get_article_list.php', {
      params: {
        value: query.toLowerCase(),
        limit,
        csrf_guard_key: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      }
    });
    
    console.log(`📡 [DOCPART] Ответ API:`, response.data);
    
    let items = response.data?.list || response.data?.data || response.data || [];
    
    if (!Array.isArray(items) || items.length === 0) return [];
    
    const results = items.slice(0, limit).map((item: any) => ({
      id: `docpart_${item.id || item.article || item.code || Math.random()}`,
      name: item.name || item.title || `Товар ${item.article || item.code}`,
      article: item.article || item.code || 'N/A',
      manufacturer: item.manufacturer || item.brand || 'Docpart',
      source: 'docpart' as const,
      url: `/product/docpart_${item.id || item.article || item.code}`
    }));
    
    console.log(`✅ [DOCPART] Найдено товаров:`, results.length);
    return results;
  } catch (error) {
    console.error('❌ [DOCPART] Общая ошибка поиска по Docpart:', error);
    return [];
  }
};

// Поиск по UCats API
const searchUcats = async (query: string, limit: number = 10): Promise<ISearchResult[]> => {
  try {
    console.log(`🔍 [UCATS] Поиск по запросу: "${query}"`);
    
      // Пробуем РАБОЧИЕ типы каталогов для поиска
  const catalogTypes = [
    'shiny', 'accessories', 'wheels', 'tires', 'caps', 'batteries', 'oils'
  ];
    let allResults: any[] = [];
    
          for (const catalogType of catalogTypes) {
        try {
          console.log(`🔍 [UCATS] Пробуем тип каталога: ${catalogType}`);
          
          // Пробуем с разными лимитами для лучшего покрытия
          const response = await getUcatsProducts({
            search: query.toLowerCase(),
            limit: Math.max(5, Math.ceil(limit / 2)), // Увеличиваем лимит для каждого типа
            page: 1,
            catalog_type: catalogType
          });
          
          if (response.success && response.data && Array.isArray(response.data)) {
            console.log(`✅ [UCATS] ${catalogType}: найдено ${response.data.length} товаров`);
            allResults.push(...response.data);
          }
        } catch (typeError) {
          console.log(`⚠️ [UCATS] Ошибка для типа ${catalogType}:`, typeError);
          // Пробуем повторить запрос с меньшим лимитом
          try {
            const retryResponse = await getUcatsProducts({
              search: query.toLowerCase(),
              limit: 3, // Меньший лимит для retry
              page: 1,
              catalog_type: catalogType
            });
            
            if (retryResponse.success && retryResponse.data && Array.isArray(retryResponse.data)) {
              console.log(`🔄 [UCATS] Retry успешен для ${catalogType}: найдено ${retryResponse.data.length} товаров`);
              allResults.push(...retryResponse.data);
            }
          } catch (retryError) {
            console.log(`❌ [UCATS] Retry тоже не удался для ${catalogType}:`, retryError);
            continue; // Продолжаем с следующим типом
          }
        }
      }

    if (allResults.length === 0) {
      console.log(`⚠️ [UCATS] Не найдено товаров ни в одном типе каталога`);
      return [];
    }

    // Убираем дубликаты по коду
    const uniqueResults = allResults.filter((item, index, self) => 
      index === self.findIndex(t => t.code === item.code)
    );

    const results = uniqueResults.slice(0, limit).map((item: any) => ({
      id: `ucats_${item.id || item.code || Math.random()}`,
      name: item.name || item.title || `UCats товар ${item.code}`,
      article: item.code || 'N/A',
      manufacturer: item.manufacturer || item.brand || 'UCats',
      source: 'ucats' as const,
      url: `/product/ucats_${item.id || item.code}`
    }));

    console.log(`✅ [UCATS] Итого найдено товаров:`, results.length);
    return results;
  } catch (error) {
    console.error('❌ [UCATS] Общая ошибка поиска по UCats:', error);
    return [];
  }
};

// Кэш для результатов поиска
const searchCache = new Map<string, { results: ISearchResult[]; timestamp: number }>();
const CACHE_DURATION = 5000; // 5 секунд

// Очистка старых записей кэша
setInterval(() => {
  const now = Date.now();
  for (const [key, value] of searchCache.entries()) {
    if (now - value.timestamp > CACHE_DURATION) {
      searchCache.delete(key);
    }
  }
}, CACHE_DURATION);

// Универсальный поиск по всем источникам
export const universalSearch = async (params: IUniversalSearchParams): Promise<IUniversalSearchResponse> => {
  const { query, limit = 10 } = params;
  console.log(`🔍 [UNIVERSAL_SEARCH] Начинаем поиск по запросу: "${query}"`);
  const startTime = performance.now();

  try {
    // Используем новый API для универсального поиска
    const response = await apiClient.get('/api/search_api.php', {
      params: {
        query,
        limit,
        page: 1
      }
    });

    const endTime = performance.now();
    const duration = (endTime - startTime).toFixed(2);
    
    console.log(`✅ [UNIVERSAL_SEARCH] Поиск завершен за ${duration}ms`);
    console.log(`📊 [UNIVERSAL_SEARCH] Найдено товаров:`, response.data?.data?.length || 0);
    
    if (response.data?.success) {
      return {
        success: true,
        results: response.data.data || [],
        total: response.data.total || 0,
        page: response.data.page || 1,
        pages: response.data.pages || 1
      };
    } else {
      throw new Error(response.data?.error || 'Unknown error');
    }
  } catch (error) {
    console.error('❌ [UNIVERSAL_SEARCH] Ошибка поиска:', error);
    
    // Fallback к старому поиску если новый API недоступен
    console.log('🔄 [UNIVERSAL_SEARCH] Пробуем fallback поиск...');
    
    const [catalogResults, docpartResults, ucatsResults] = await Promise.allSettled([
      searchCatalog(query, limit),
      searchDocpart(query, limit),
      searchUcats(query, limit)
    ]);

    const results: ISearchResult[] = [];

    if (catalogResults.status === 'fulfilled') {
      results.push(...catalogResults.value);
    }
    if (docpartResults.status === 'fulfilled') {
      results.push(...docpartResults.value);
    }
    if (ucatsResults.status === 'fulfilled') {
      results.push(...ucatsResults.value);
    }

    return {
      success: true,
      results: results.slice(0, limit),
      total: results.length,
      page: 1,
      pages: 1
    };
  }
};
