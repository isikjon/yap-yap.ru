export const formatCategoryName = (name: string, useBreaks: boolean = false): string => {
  if (useBreaks) {
    return name.replace(/&nbsp;/g, '<br>');
  }
  return name.replace(/&nbsp;/g, '\n');
};

export const cleanCategoryName = (name: string): string => {
  return name.replace(/&nbsp;/g, ' ').replace(/<[^>]*>/g, '');
}; 