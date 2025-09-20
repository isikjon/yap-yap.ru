<template>
	<nav
		class="x-ident ~/md:~mt-[20px]/[35px] flex flex-wrap items-center gap-[6px] text-xs md:text-sm text-black text-left justify-start"
	>
		<RouterLink
			to="/"
			class="text-[#777] no-underline transition-colors duration-200 hover:text-[#0A49BC]"
			>Главная
		</RouterLink>
		<RouterLink v-for="item in crumbs" :to="item.path">
			<span class="text-[#777] font-normal mx-[2px]"> / </span>
			<span class="font-normal text-[#0A49BC]">{{ item.name }}</span>
		</RouterLink>
	</nav>
</template>

<script setup lang="ts">
defineProps<{
	crumbs?: { path: string; name: string }[];
}>();
</script>
