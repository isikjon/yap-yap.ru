import type { ICatalogItem, IUcatsCatalogItem, IUcatsSubcategory } from '../types/catalog';
import type { IUniversalProductsParams } from '../types/product';

const adaptUcatsSubcategory = (subcategory: IUcatsSubcategory): ICatalogItem => {
  return {
    id: subcategory.id,
    name: subcategory.name,
    alias: subcategory.alias,
    url: subcategory.url,
    image: subcategory.image,
    count: subcategory.count,
    published: subcategory.published,
    order: 0,
    title_tag: '',
    description_tag: '',
    level: 1,
    parent_id: 0,
    has_subcategories: false,
    subcategories: [],
    subcategories_count: 0
  };
};

const adaptUcatsCatalogItem = (ucatsItem: IUcatsCatalogItem): ICatalogItem => {
  const adaptedSubcategories = ucatsItem.subcategories.map(adaptUcatsSubcategory);

  return {
    id: ucatsItem.id,
    name: ucatsItem.name,
    alias: ucatsItem.alias,
    url: ucatsItem.url,
    image: ucatsItem.image,
    count: ucatsItem.count,
    published: ucatsItem.published,
    order: ucatsItem.order,
    title_tag: ucatsItem.title_tag,
    description_tag: ucatsItem.description_tag,
    level: ucatsItem.level,
    parent_id: ucatsItem.parent_id,
    has_subcategories: ucatsItem.has_subcategories,
    subcategories: adaptedSubcategories,
    subcategories_count: ucatsItem.subcategories_count,
    type: ucatsItem.type,
    ucats_type: ucatsItem.ucats_type
  };
};

const getProductsParamsFromCategoryId = (
  categoryId: string | number, 
  catalogItems: ICatalogItem[]
): IUniversalProductsParams => {
  
  const findCategoryById = (items: ICatalogItem[], targetId: string | number): ICatalogItem | null => {
    for (const item of items) {
      if (item.id === targetId) {
        return item;
      }
      if (item.subcategories && item.subcategories.length > 0) {
        const found = findCategoryById(item.subcategories, targetId);
        if (found) return found;
      }
    }
    return null;
  };

  const findParentCategory = (items: ICatalogItem[], targetId: string | number): ICatalogItem | null => {
    for (const item of items) {
      if (item.subcategories && item.subcategories.length > 0) {
        const hasSubcategory = item.subcategories.some(sub => sub.id === targetId);
        if (hasSubcategory) {
          return item;
        }
        const found = findParentCategory(item.subcategories, targetId);
        if (found) return found;
      }
    }
    return null;
  };

  const category = findCategoryById(catalogItems, categoryId);
  const parentCategory = findParentCategory(catalogItems, categoryId);

  if (category && typeof category.id === 'string' && category.hasOwnProperty('type')) {
    
    if (parentCategory && typeof parentCategory.id === 'string' && parentCategory.hasOwnProperty('ucats_type')) {
      return {
        catalog_type: parentCategory.alias,
        group: category.id,
        page: 1,
        limit: 20
      };
    }
    
    if (category.hasOwnProperty('ucats_type')) {
      return {
        catalog_type: category.alias,
        page: 1,
        limit: 20
      };
    }
  }

  return {
    category_id: categoryId,
    page: 1,
    limit: 20
  };
};

export const catalogAdapter = {
  adaptUcatsCatalog: (ucatsItems: IUcatsCatalogItem[]): ICatalogItem[] => {
    return ucatsItems.map(adaptUcatsCatalogItem);
  },
  isUcatsFormat: (item: any): item is IUcatsCatalogItem => {
    return typeof item.id === 'string' && 
           item.hasOwnProperty('type') && 
           item.hasOwnProperty('ucats_type');
  },
  getProductsParams: getProductsParamsFromCategoryId,
  isUcatsCategory: (categoryId: string | number): boolean => {
    return typeof categoryId === 'string' && categoryId.startsWith('ucats_');
  }
}; 