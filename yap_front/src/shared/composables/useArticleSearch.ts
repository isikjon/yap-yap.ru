import { ref, computed } from 'vue';
import { universalSearch } from '../api';
import type { ISearchResult, IUniversalSearchResponse } from '../api/search';

export function useArticleSearch() {
  const searchQuery = ref('');
  const searchResults = ref<IUniversalSearchResponse | null>(null);
  const loading = ref(false);
  const error = ref<string | null>(null);
  const isDropdownVisible = ref(false);
  
  let searchTimeout: number | null = null;

  const hasResults = computed(() => {
    return searchResults.value?.results && searchResults.value.results.length > 0;
  });

  const displayResults = computed((): ISearchResult[] => {
    return searchResults.value?.results || [];
  });

  const performSearch = async (query: string) => {
    const timestamp = () => {
      const now = new Date();
      const time = now.toLocaleTimeString('ru-RU', { 
        hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit'
      } as any);
      const ms = now.getMilliseconds().toString().padStart(3, '0');
      return `${time}.${ms}`;
    };

    console.log(`🎯 [${timestamp()}] useArticleSearch: performSearch called with query:`, query);
    
    if (!query || query.length < 2) {
      console.log(`⚠️ [${timestamp()}] Query too short, clearing results`);
      searchResults.value = null;
      isDropdownVisible.value = false;
      return;
    }

    console.log(`🔄 [${timestamp()}] Starting search process...`);
    loading.value = true;
    error.value = null;

    try {
      console.log(`📞 [${timestamp()}] Calling universalSearch API...`);
      const response = await universalSearch({ query, limit: 15 });
      console.log(`📨 [${timestamp()}] API response received:`, response);
      
      if (response.success && response.results && response.results.length > 0) {
        console.log(`✅ [${timestamp()}] Search successful, found`, response.results.length, 'items');
        searchResults.value = response;
        isDropdownVisible.value = true;
        console.log(`👁️ [${timestamp()}] Dropdown set to visible`);
      } else {
        console.log(`❌ [${timestamp()}] No results found in response`);
        error.value = 'Товары не найдены';
        isDropdownVisible.value = false;
      }
    } catch (err) {
      console.error(`💥 [${timestamp()}] Search error caught in useArticleSearch:`, err);
      error.value = err instanceof Error ? err.message : 'Ошибка при поиске товаров';
      console.error('Error searching products:', err);
      isDropdownVisible.value = false;
    } finally {
      loading.value = false;
      console.log(`🏁 [${timestamp()}] Search process completed`);
    }
  };

  const searchWithDebounce = (query: string) => {
    if (searchTimeout) {
      clearTimeout(searchTimeout);
    }

    // Мгновенный поиск без задержки
    performSearch(query);
  };

  const updateQuery = (query: string) => {
    console.log('🔤 updateQuery called with:', query);
    searchQuery.value = query;
    
    if (query.length === 0) {
      console.log('🧹 Clearing search (empty query)');
      clearSearch();
    } else {
      console.log('⚡ Мгновенный поиск');
      searchWithDebounce(query);
    }
  };

  const clearSearch = () => {
    searchQuery.value = '';
    searchResults.value = null;
    isDropdownVisible.value = false;
    error.value = null;
    
    if (searchTimeout) {
      clearTimeout(searchTimeout);
      searchTimeout = null;
    }
  };

  const hideDropdown = () => {
    isDropdownVisible.value = false;
  };

  const showDropdown = () => {
    if (hasResults.value || (searchResults.value && searchResults.value.results.length === 0)) {
      isDropdownVisible.value = true;
    }
  };

  const selectResult = (result: ISearchResult) => {
    hideDropdown();
    return result;
  };

  return {
    searchQuery,
    searchResults,
    loading,
    error,
    isDropdownVisible,
    hasResults,
    displayResults,
    updateQuery,
    clearSearch,
    hideDropdown,
    showDropdown,
    selectResult,
    performSearch
  };
} 