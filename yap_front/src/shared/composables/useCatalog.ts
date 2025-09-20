import { ref } from 'vue';
import { getUcatsCatalog } from '@/shared/api';
import type { ICatalogItem } from '@/shared/types';

export const useCatalogCategories = (showAll: boolean = false) => {
  const catalogItems = ref<ICatalogItem[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);
  const products = ref<any[]>([]);

  const priorityCategories = [
    'masla-i-texnicheskie-zhidkosti',
    'svechi',
    'shhetki-stekloochistitelya',
    'avtolampy',
    'avtohimiya',
    'akkumulyatory',
    'shiny-i-diski'
  ];

  const ucatsPriorityCategories = [
    'shiny',              
    'kolesnye-diski',     
    'avtoximiya',         
    'to', 
    'akkumulyatory',      
    'avtoaksessuary',     
    'kolpaki'             
  ];

  const isUcatsFormat = (items: ICatalogItem[]): boolean => {
    return items.length > 0 && typeof items[0].id === 'string' && items[0].hasOwnProperty('type');
  };

  const loadCatalog = async () => {
    try {
      loading.value = true;
      error.value = null;
      
      const response = await getUcatsCatalog();
      
      if (response.success) {
        const topLevelItems = response.data.filter(item => 
          item.published && item.level === 0
        );
        
        if (showAll) {
          catalogItems.value = topLevelItems.sort((a, b) => a.order - b.order);
        } else {
          const isUcats = isUcatsFormat(topLevelItems);
          const prioritiesToUse = isUcats ? ucatsPriorityCategories : priorityCategories;
          
          const priorityItems: ICatalogItem[] = [];
          prioritiesToUse.forEach(alias => {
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

  const loadProducts = async (categoryId: number | string) => {
    try {
      loading.value = true;
      error.value = null;
      
      const { getUcatsProducts } = await import('@/shared/api/catalog');
      
      const response = await getUcatsProducts(categoryId);
      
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

export const useCatalog = (showAll: boolean = false) => useCatalogCategories(showAll); 