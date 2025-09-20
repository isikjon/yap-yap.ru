<template>
	<PageLayout>
		<BreadCrumbs :crumbs /> 
		<img src="/public/images/404.png" class="mx-auto mt-[20px] max-w-[90%] md:max-w-[567px] lg:max-w-[867px] lg:mt-[-45px]" alt="" />
        <div class="text-center text-[14px] md:text-[24px] p-[0_20px] font-bold lg:mb-[45px] mb-[25px] lg:mt-[-60px]">К сожалению такой страницы не существует</div>
        <div class="text-center"> 
        <RouterLink to="/" class="p-[15px_10px] font-[400] w-[140px] md:w-[257px] text-[#fff] text-[14px] md:text-[20px] hover:bg-[#083FA4] uppercase border border-[#0A49BC] rounded-[10px] bg-[#0A49BC] inline-block mx-[10px]">На главную</RouterLink>
        <RouterLink to="/catalog_categories" class="p-[15px_10px] font-[400] w-[140px] md:w-[254px] text-[#fff] text-[14px] md:text-[20px] hover:bg-[#000] uppercase border border-[##1B1B1B] rounded-[10px] bg-[#1B1B1B] inline-block mx-[10px]">В каталог</RouterLink>
        </div>
        
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";

const crumbs = [{ path: "/404", name: "404" }];
</script>
