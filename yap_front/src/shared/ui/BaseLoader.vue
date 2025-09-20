<template>
  <div class="flex flex-col items-center justify-center" :class="containerClass">
    <img 
      src="/images/preloader.gif" 
      alt="Загрузка..." 
      :class="imageClass"
    />
    <div v-if="showText" :class="textClass">
      {{ text }}
    </div>
  </div>
</template>

<script setup lang="ts">
interface Props {
  text?: string;
  showText?: boolean;
  size?: 'small' | 'medium' | 'large';
  containerClass?: string;
  imageClass?: string;
  textClass?: string;
}

const props = withDefaults(defineProps<Props>(), {
  text: 'Загрузка...',
  showText: false,
  size: 'medium',
  containerClass: '',
  imageClass: '',
  textClass: 'text-[#777] mt-2'
});

const sizeClasses = {
  small: 'w-6 h-6',
  medium: 'w-8 h-8',
  large: 'w-12 h-12'
};

const imageClass = props.imageClass || sizeClasses[props.size];
</script> 