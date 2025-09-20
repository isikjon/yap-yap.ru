<template>
	<svg
		width="31"
		height="27"
		viewBox="0 0 31 27"
		fill="none"
		xmlns="http://www.w3.org/2000/svg"
	>
		<path
			d="M8.975 1.29346C4.57063 1.29346 1 4.88039 1 9.30488C1 17.3163 10.425 24.5994 15.5 26.2935C20.575 24.5994 30 17.3163 30 9.30488C30 4.88039 26.4294 1.29346 22.025 1.29346C19.328 1.29346 16.9428 2.63865 15.5 4.69758C14.7646 3.64532 13.7877 2.78656 12.6519 2.19401C11.5161 1.60145 10.2548 1.29255 8.975 1.29346Z"
			stroke="currentColor"
			stroke-linecap="round"
			stroke-linejoin="round"
			:fill="fill ? 'currentColor' : 'none'"
		/>
	</svg>
</template>

<script setup lang="ts">
defineProps<{
	fill?: boolean;
}>();
</script>
