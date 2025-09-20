<template>
	<Header />
	<main class="flex flex-col">
		<Search />
		<slot></slot>
	</main>
	<Footer />
</template>

<script setup lang="ts">
import Header from "@/widgets/Header.vue";
import Footer from "@/widgets/Footer.vue";
import Search from "@/widgets/Search.vue";
</script>
