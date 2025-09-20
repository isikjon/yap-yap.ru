<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<Cart />
	</PageLayout>
</template>

<script setup lang="ts">
import { onMounted, onUnmounted } from 'vue';
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import Cart from "@/widgets/Cart.vue";

const crumbs = [{ path: "/cart", name: "Корзина" }];

let stickyElement: HTMLElement | null = null;
let originalTop = 0;
let originalLeft = 0;
let originalWidth = 0;
let stickyState: 'relative' | 'fixed' = 'relative';
let scrollThrottleTimeout: number | null = null;


onMounted(() => {
  // Слушаем события от футера
  window.addEventListener('footer-state-changed', handleFooterStateChange);
  
  setTimeout(() => {
    initFixedSticky();
  }, 800);
});

onUnmounted(() => {
  if (stickyElement) {
    window.removeEventListener('scroll', throttledHandleScroll);
    window.removeEventListener('resize', handleResize);
  }
  if (scrollThrottleTimeout) {
    clearTimeout(scrollThrottleTimeout);
  }
  window.removeEventListener('footer-state-changed', handleFooterStateChange);
});

const handleFooterStateChange = () => {
  // Ничего не делаем - футер не влияет на sticky блок
};

// Устанавливаем масштаб 90%
const detectBrowserZoom = () => {
  document.body.setAttribute('data-zoom', '90');
  document.body.classList.add('zoom-90');
};

const initFixedSticky = () => {
  detectBrowserZoom();
  
  const selectors = [
    '.moon-bg-dark.lg\\:bg-\\[\\#F5F5F5\\].mt-\\[25px\\].lg\\:p-\\[20px_20px_30px\\].md\\:\\[30px_20px\\].rounded-\\[12px\\].text-\\[18px\\].sticky.top-\\[20px\\].z-10',
    '[class*="moon-bg-dark"][class*="lg:bg-[#F5F5F5]"][class*="rounded-[12px]"][class*="text-[18px]"]',
    '.moon-bg-dark',
  ];
  
  for (const selector of selectors) {
    stickyElement = document.querySelector(selector) as HTMLElement;
    if (stickyElement) {
      break;
    }
  }
  
  if (!stickyElement) {
    return;
  }
  
  updateOriginalPosition();
  
  window.addEventListener('scroll', throttledHandleScroll, { passive: true });
  window.addEventListener('resize', handleResize, { passive: true });
  
  handleScroll();
};

const updateOriginalPosition = () => {
  if (!stickyElement) return;
  
  const currentPosition = stickyElement.style.getPropertyValue('position');
  const currentTop = stickyElement.style.getPropertyValue('top');
  const currentLeft = stickyElement.style.getPropertyValue('left');
  const currentWidth = stickyElement.style.getPropertyValue('width');
  const currentZIndex = stickyElement.style.getPropertyValue('z-index');
  
  stickyElement.style.removeProperty('position');
  stickyElement.style.removeProperty('top');
  stickyElement.style.removeProperty('left');
  stickyElement.style.removeProperty('width');
  stickyElement.style.removeProperty('z-index');
  
  const rect = stickyElement.getBoundingClientRect();
  
  originalTop = rect.top + window.pageYOffset;
  
  if (originalLeft === 0) {
    originalLeft = 1400.7;
  }
  
  if (originalWidth === 0) {
    originalWidth = stickyElement.offsetWidth;
  }
  
  if (currentPosition) stickyElement.style.setProperty('position', currentPosition, 'important');
  if (currentTop) stickyElement.style.setProperty('top', currentTop, 'important');
  if (currentLeft) stickyElement.style.setProperty('left', currentLeft, 'important');
  if (currentWidth) stickyElement.style.setProperty('width', currentWidth, 'important');
  if (currentZIndex) stickyElement.style.setProperty('z-index', currentZIndex, 'important');
};

const throttledHandleScroll = () => {
  if (scrollThrottleTimeout) return;
  
  scrollThrottleTimeout = window.setTimeout(() => {
    handleScroll();
    scrollThrottleTimeout = null;
  }, 16);
};

const handleScroll = () => {
  if (!stickyElement) return;
  
  const scrollTop = window.pageYOffset;
  
  let newState: 'relative' | 'fixed' = 'relative';
  
  if (scrollTop > originalTop - 100) {
    newState = 'fixed';
  }
  
  if (newState !== stickyState) {
    stickyState = newState;
    
    if (stickyState === 'fixed') {
      stickyElement.style.setProperty('position', 'fixed', 'important');
      stickyElement.style.setProperty('top', '100px', 'important');
      stickyElement.style.setProperty('left', `${originalLeft}px`, 'important');
      stickyElement.style.setProperty('width', `${originalWidth}px`, 'important');
      stickyElement.style.setProperty('z-index', '1000', 'important');
    } else {
      stickyElement.style.setProperty('position', 'relative', 'important');
      stickyElement.style.setProperty('top', 'auto', 'important');
      stickyElement.style.setProperty('left', 'auto', 'important');
      stickyElement.style.setProperty('width', 'auto', 'important');
      stickyElement.style.setProperty('z-index', 'auto', 'important');
    }
  }
};

const handleResize = () => {
  if (!stickyElement) return;
  
  // Обновляем масштаб браузера
  detectBrowserZoom();
};
</script>

<style>
/* Стили для правильного sticky поведения */
body,html {
  zoom: .9 !important;
}
body {
  zoom: .9 !important;
}
html {
  zoom: .9 !important;
}

/* Убираем все CSS sticky стили - используем только JavaScript */
.moon-bg-dark.lg\:bg-\[#F5F5F5\].mt-\[25px\].lg\:p-\[20px_20px_30px\].md\:\[30px_20px\].rounded-\[12px\].text-\[18px\].sticky.top-\[20px\].z-10 {
  position: relative !important;
  top: auto !important;
  left: auto !important;
  width: auto !important;
  z-index: auto !important;
}

div[class*="moon-bg-dark"][class*="lg:bg-[#F5F5F5]"][class*="rounded-[12px]"][class*="text-[18px]"] {
  position: relative !important;
  top: auto !important;
  left: auto !important;
  width: auto !important;
  z-index: auto !important;
}

/* Убираем отступ для основного контента */
.cart-main-content {
  margin-left: 0;
}

/* Обеспечиваем правильный контекст */
.lg\:flex {
  align-items: flex-start;
  position: relative;
}

/* Для мобильных устройств отключаем sticky */
@media (max-width: 1023px) {
  .sticky-active {
    box-shadow: none !important;
    z-index: auto !important;
    position: relative !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
  }
}

/* ПРИНУДИТЕЛЬНЫЕ стили для масштаба 90% */
body.zoom-90,
body[data-zoom="90"] {
  /* Обеспечиваем правильное центрирование контента */
  .lg\:flex {
    max-width: none !important;
    margin: 0 auto !important;
    padding: 0 !important;
  }
  
  /* Корректировка для основного контейнера */
  div[class*="moon-bg-dark"][class*="lg:bg-[#F5F5F5]"][class*="rounded-[12px]"][class*="text-[18px]"] {
    box-sizing: border-box !important;
    max-width: none !important;
    width: auto !important;
  }
  
  /* Предотвращаем горизонтальное переполнение */
  overflow-x: hidden !important;
  
  /* Корректировка для всех fixed элементов при 90% масштабе */
  *[style*="position: fixed"] {
    max-width: calc(100vw - 20px) !important;
  }
}



/* Fallback: стили для разных размеров при 90% масштабе */
@media (min-width: 1296px) and (max-width: 1400px),
       (min-width: 1382px) and (max-width: 1450px) {
  /* Обеспечиваем правильное центрирование контента */
  .lg\:flex {
    max-width: none !important;
    margin: 0 auto !important;
    padding: 0 !important;
  }
  
  /* Корректировка для основного контейнера */
  div[class*="moon-bg-dark"][class*="lg:bg-[#F5F5F5]"][class*="rounded-[12px]"][class*="text-[18px]"] {
    box-sizing: border-box !important;
    max-width: none !important;
    width: auto !important;
  }
  
  /* Предотвращаем горизонтальное переполнение */
  body {
    overflow-x: hidden !important;
  }
  
  /* Корректировка для всех fixed элементов при 90% масштабе */
  *[style*="position: fixed"] {
    max-width: calc(100vw - 20px) !important;
  }
}

/* Дополнительные стили */
div[class*="moon-bg-dark"][class*="lg:bg-[#F5F5F5]"][class*="rounded-[12px]"][class*="text-[18px]"] {
  height: fit-content;
  align-self: flex-start;
}

/* Обеспечиваем правильную высоту контейнера */
.lg\:flex {
  min-height: 100vh;
}
</style>