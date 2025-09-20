import { ref } from 'vue';
import { getStandardCatalog } from '@/shared/api';
import type { ICatalogItem } from '@/shared/types';

export const useStandardCatalog = (showAll: boolean = false) => {
  const catalogItems = ref<ICatalogItem[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);
  const products = ref<any[]>([]);

  const priorityCategories = [
    'shiny-i-diski',
    'akkumulyatory',
    'avtohimiya',
    'avtolampy',
    'shhetki-stekloochistitelya',
    'zapchasti-dlya-to',
    'masla-i-texnicheskie-zhidkosti'
  ];

  const loadCatalog = async () => {
    try {
      loading.value = true;
      error.value = null;
      
      const response = await getStandardCatalog();
      
      if (response.success) {
        const topLevelItems = response.data.filter(item => 
          item.published && item.level === 0
        );
        
        if (showAll) {
          catalogItems.value = topLevelItems.sort((a, b) => a.order - b.order);
        } else {
          const priorityItems: ICatalogItem[] = [];
          priorityCategories.forEach(alias => {
            const item = topLevelItems.find(item => item.alias === alias);
            if (item) {
              priorityItems.push(item);
            }
          });

          if (priorityItems.length < 7) {
            const usedAliases = priorityItems.map(item => item.alias);
            const remainingItems = topLevelItems
              .filter(item => !usedAliases.includes(item.alias))
              .sort((a, b) => a.order - b.order);
            
            const needed = 7 - priorityItems.length;
            priorityItems.push(...remainingItems.slice(0, needed));
          }

          catalogItems.value = priorityItems.slice(0, 7);
        }
      } else {
        throw new Error('Не удалось загрузить каталог');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки каталога:', err);
    } finally {
      loading.value = false;
    }
  };

  const loadProducts = async (categoryId: number | string, page: number = 1, limit: number = 8) => {
    try {
      loading.value = true;
      error.value = null;
      
      const { getStandardProducts } = await import('@/shared/api/catalog');
      
      const response = await getStandardProducts(categoryId, page, limit);
      
      if (response.success) {
        products.value = response.data;
      } else {
        throw new Error('Не удалось загрузить продукты');
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Неизвестная ошибка';
      console.error('Ошибка загрузки продуктов:', err);
      products.value = [];
    } finally {
      loading.value = false;
    }
  };

  return {
    catalogItems,
    loading,
    error,
    products,
    loadCatalog,
    loadProducts
  };
}; 