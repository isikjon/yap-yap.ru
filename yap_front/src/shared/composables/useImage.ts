import { getImageUrl as getImageUrlUtil } from '@/shared/config';

export const useImage = () => {
  const getImageUrl = (imagePath: string): string => {
    return getImageUrlUtil(imagePath);
  };

  return {
    getImageUrl
  };
}; 