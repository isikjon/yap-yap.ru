<template>
	<div class="x-ident mt-[52px] lg:mt-[83px]">
		<h1
			class="title sm:px-0 ~/md:~px-[15px]/[24px] md:px-0 text-[25px] lg:text-[50px] l:text-[64px] xl:text-[69px]"
		>
			Каталог
		</h1>
	</div>
	<div v-if="loading" class="x-ident mt-[40px] text-center py-8">
		<BaseLoader size="large" show-text text="Загрузка каталога..." />
	</div>
	<div
		v-else-if="error"
		class="x-ident mt-[40px] text-center py-8 text-red-500"
	>
		<div class="text-lg">Ошибка загрузки каталога: {{ error }}</div>
	</div>
	<div
		v-else
		class="px-0 md:~md/lg:~px-[24px]/[100px] l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] xl:pl-[210px] xl:pr-[177px] mx-auto w-full lg:max-w-[1920px] mt-[29px] lg:mt-[40px] static"
	>
		<div
			ref="mainCategoryBlock"
			class="moon-bg-dark md:w-[264px] md:min-h-[460px] l:w-[313px] xl:w-[350px] bg-[#F9F9F9] py-[10px] lg:py-[25px] rounded-[10px] relative z-10"
		>
			<ul class="space-y-2">
				<li v-if="isMobileView && (activeCategoryId || isActive)">
					<div
						v-if="isMobileView && (activeCategoryId || isActive)"
						class="flex items-center lg:py-[4px] lg:px-4 pt-[10px] pl-[24px] gap-1 cursor-pointer hover:text-[#0A49BC]"
						:class="{ 'text-[#0A49BC]': isActive }"
						@click="close"
					>
						<svg
							width="7"
							height="13"
							viewBox="0 0 7 13"
							fill="none"
							xmlns="http://www.w3.org/2000/svg"
							:class="{
								'fill-[#0A49BC]': isActive,
								'fill-[#777]': !isActive,
							}"
						>
							<path
								d="M1.19633 6.5L6.85467 0.83072C6.90125 0.785032 6.93808 0.730791 6.96303 0.671135C6.98797 0.611479 7.00053 0.547592 6.99998 0.483172C6.99943 0.418751 6.98579 0.355077 6.95983 0.295833C6.93387 0.236589 6.89612 0.182952 6.84877 0.138025C6.80141 0.0930989 6.74538 0.0577752 6.68393 0.0340984C6.62248 0.0104217 6.55682 -0.00113802 6.49075 8.8285e-05C6.42469 0.00131459 6.35953 0.0153026 6.29904 0.0412427C6.23856 0.0671829 6.18395 0.10456 6.13838 0.151211L0.141552 6.16025C0.050785 6.2512 0 6.3731 0 6.5C0 6.6269 0.050785 6.7488 0.141552 6.83975L6.13838 12.8488C6.18395 12.8954 6.23856 12.9328 6.29904 12.9588C6.35953 12.9847 6.42469 12.9987 6.49075 12.9999C6.55682 13.0011 6.62248 12.9896 6.68393 12.9659C6.74538 12.9422 6.80141 12.9069 6.84877 12.862C6.89612 12.817 6.93387 12.7634 6.95983 12.7042C6.98579 12.6449 6.99943 12.5812 6.99998 12.5168C7.00053 12.4524 6.98797 12.3885 6.96303 12.3289C6.93808 12.2692 6.90125 12.215 6.85467 12.1693L1.19633 6.5Z"
								fill="#1B1B1B"
							/>
						</svg>
						<span class="xl:text-[20px]">Назад</span>
					</div>
				</li>
				<template v-if="!isMobileView || !activeCategoryId">
					<li>
						<div
							class="flex items-center py-[4px] px-4 cursor-pointer hover:text-[#0A49BC]"
							@click="toggleParts"
							:class="{
								'text-[#0A49BC]': isActive,
								hidden: isMobileView && isActive,
							}"
						>
							<span class="whitespace-pre-line xl:text-[20px]"
								>Запчасти</span
							>
							<svg
								width="7"
								height="14"
								viewBox="0 0 7 14"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
								class="ml-auto transform transition-transform"
								:class="{
									'fill-[#0A49BC]': isActive,
									'fill-[#777]': !isActive,
								}"
							>
								<path
									d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
								/>
							</svg>
						</div>
						<div
							v-if="isActive"
							class="rounded-[10px] bg-[#F9F9F9] moon-bg-dark md:absolute md:ml-[285px] l:ml-[345px] xl:ml-[387px] top-0 subcategory-panel"
							:style="subcategoryPanelStyle"
						>
							<div class="subcategory-content moon-bg-dark">
								<div
									v-if="toLoading"
									class="flex items-center justify-center py-8"
								>
									<BaseLoader
										size="medium"
										show-text
										text="Загрузка..."
									/>
								</div>
								<CatalogMenuFilter />
							</div>
						</div>
					</li>
					<li
						v-for="category in catalogItems"
						:key="category.id"
						:class="{ hidden: isMobileView && isActive }"
					>
						<div
							v-if="
								category.alias === 'to' ||
								category.ucats_type === 'to'
							"
							class="flex items-center py-[4px] px-4 cursor-pointer hover:text-[#0A49BC]"
							@click="toggleCategory(category)"
							:class="{
								'text-[#0A49BC]':
									category.id === activeCategoryId,
							}"
						>
							<span
								v-html="formatCategoryName(category.name)"
								class="whitespace-pre-line xl:text-[20px]"
							></span>
							<!-- <span class="whitespace-pre-line">тест 1</span> -->
							<svg
								width="7"
								height="14"
								viewBox="0 0 7 14"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
								class="ml-auto transform transition-transform"
								:class="{
									'fill-[#0A49BC]':
										category.id === activeCategoryId,
									'fill-[#777]':
										category.id !== activeCategoryId,
								}"
							>
								<path
									d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
								/>
							</svg>
						</div>
						<div
							v-else-if="category.subcategories.length > 0"
							class="flex items-center py-[4px] px-4 cursor-pointer hover:text-[#0A49BC]"
							@click="toggleCategory(category)"
							:class="{
								'text-[#0A49BC]':
									category.id === activeCategoryId,
							}"
						>
							<span
								v-html="formatCategoryName(category.name)"
								class="whitespace-pre-line xl:text-[20px]"
							></span>
							<!-- <span class="whitespace-pre-line">тест 2</span> -->
							<svg
								width="7"
								height="14"
								viewBox="0 0 7 14"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
								class="ml-auto transform transition-transform"
								:class="{
									'fill-[#0A49BC]':
										category.id === activeCategoryId,
									'fill-[#777]':
										category.id !== activeCategoryId,
								}"
							>
								<path
									d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
								/>
							</svg>
						</div>
						<div
							v-else
							@click="handleCategoryClick(category)"
							class="flex items-center py-[4px] px-4 cursor-pointer hover:text-[#0A49BC]"
						>
							<span
								v-html="formatCategoryName(category.name)"
								class="whitespace-pre-line xl:text-[20px]"
							></span>
							<!-- <span class="whitespace-pre-line">тест 3</span> -->
						</div>
						<div
							v-if="
								category.id === activeCategoryId &&
								(category.alias === 'to' ||
									category.ucats_type === 'to')
							"
							class="rounded-[10px] bg-[#F9F9F9] md:absolute md:ml-[285px] top-0 subcategory-panel l:ml-[345px] xl:ml-[387px]"
							:style="subcategoryPanelStyle"
						>
							<div class="subcategory-content moon-bg-dark">
								<div
									v-if="toLoading"
									class="flex items-center justify-center py-8"
								>
									<BaseLoader
										size="medium"
										show-text
										text="Загрузка..."
									/>
								</div>
								<div v-else class="flex w-full">
									<div class="w-[33%] overflow-y-auto pr-2">
										<ul
											class="pt-[5px] pl-2 md:pl-4 space-y-2"
										>
											<li
												v-for="mark in toMarks"
												:key="mark.id"
											>
												<div
													@click="toggleToMark(mark)"
													class="flex items-center py-3 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC] w-full"
													:class="{
														'text-[#0A49BC] bg-gray-50':
															selectedToMark?.id ===
															mark.id,
													}"
												>
													<span
														class="whitespace-pre-line xl:text-[20px]"
														>{{ mark.name }}</span
													>
													<div
														class="ml-auto flex items-center"
													>
														<svg
															width="7"
															height="14"
															viewBox="0 0 7 14"
															fill="none"
															xmlns="http://www.w3.org/2000/svg"
															class="transform transition-transform"
															:class="{
																'fill-[#0A49BC]':
																	selectedToMark?.id ===
																	mark.id,
																'fill-[#777]':
																	selectedToMark?.id !==
																	mark.id,
															}"
														>
															<path
																d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
															/>
														</svg>
													</div>
												</div>
											</li>
										</ul>
									</div>
									<div
										class="w-[33%] overflow-y-auto px-2"
										v-if="selectedToMark"
									>
										<div
											v-if="toLoading"
											class="flex items-center justify-center py-8"
										>
											<BaseLoader
												size="medium"
												show-text
												text="Загрузка..."
											/>
										</div>
										<ul
											v-else-if="toModels.length > 0"
											class="pt-[5px] pl-2 md:pl-4 space-y-2"
										>
											<li
												v-for="model in toModels"
												:key="model.id"
											>
												<div
													@click="
														toggleToModel(model)
													"
													class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC] w-full"
													:class="{
														'text-[#0A49BC] bg-gray-50':
															selectedToModel?.id ===
															model.id,
													}"
												>
													<span
														class="whitespace-pre-line xl:text-[20px]"
														>{{ model.name }}</span
													>
													<div
														class="ml-auto flex items-center"
													>
														<svg
															width="7"
															height="14"
															viewBox="0 0 7 14"
															fill="none"
															xmlns="http://www.w3.org/2000/svg"
															class="transform transition-transform"
															:class="{
																'fill-[#0A49BC]':
																	selectedToModel?.id ===
																	model.id,
																'fill-[#777]':
																	selectedToModel?.id !==
																	model.id,
															}"
														>
															<path
																d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
															/>
														</svg>
													</div>
												</div>
											</li>
										</ul>
										<div
											v-else
											class="flex items-center justify-center py-8"
										>
											<div class="text-gray-500">
												Нет доступных моделей
											</div>
										</div>
									</div>

									<div
										class="flex-1 overflow-y-auto pl-2"
										v-if="selectedToModel"
									>
										<div
											v-if="toLoading"
											class="flex items-center justify-center py-8"
										>
											<BaseLoader
												size="medium"
												show-text
												text="Загрузка..."
											/>
										</div>
										<ul
											v-else-if="toModelTypes.length > 0"
											class="pt-[5px] pl-2 md:pl-4 space-y-2"
										>
											<li
												v-for="modelType in toModelTypes"
												:key="modelType.id"
												class="mx-2"
											>
												<div
													@click="
														handleToModelTypeClick(
															modelType
														)
													"
													class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC]"
												>
													<span
														class="whitespace-pre-line break-words xl:text-[20px]"
														>{{
															modelType.display_name ||
															modelType.name
														}}</span
													>
												</div>
											</li>
										</ul>
										<div
											v-else
											class="flex items-center justify-center py-8"
										>
											<div
												class="text-gray-500 xl:text-[20px]"
											>
												Нет доступных комплектаций
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div
							v-else-if="
								category.id === activeCategoryId &&
								category.subcategories.length > 0
							"
							class="rounded-[10px] bg-[#F9F9F9] md:absolute md:ml-[285px] top-0 subcategory-panel xl:ml-[387px] l:ml-[345px]"
							:style="subcategoryPanelStyle"
						>
							<div class="subcategory-content moon-bg-dark">
								<ul class="pt-[5px] pl-2 md:pl-4 space-y-2">
									<li
										v-for="subcategory in category.subcategories"
										:key="subcategory.id"
									>
										<div
											v-if="
												subcategory.subcategories
													.length > 0
											"
											class="flex items-center py-2 px-4 hover:bg-gray-100 hover:text-[#0A49BC] cursor-pointer md:w-[264px]"
											@click="
												toggleSubcategory(subcategory)
											"
										>
											<span
												v-html="
													formatCategoryName(
														subcategory.name
													)
												"
												class="whitespace-pre-line xl:text-[20px]"
											></span>
											<svg
												width="7"
												height="14"
												viewBox="0 0 7 14"
												fill="none"
												xmlns="http://www.w3.org/2000/svg"
												class="ml-auto transform transition-transform"
											>
												<path
													d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
													fill="#777777"
												/>
											</svg>
										</div>
										<div
											v-else
											@click="
												handleSubcategoryClick(
													subcategory,
													category
												)
											"
											class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC] md:w-[264px]"
										>
											<span
												v-html="
													formatCategoryName(
														subcategory.name
													)
												"
												class="whitespace-pre-line xl:text-[20px]"
											></span>
										</div>

										<ul
											v-if="
												expandedSubcategories.has(
													subcategory.id
												) &&
												subcategory.subcategories
													.length > 0
											"
											class="bg-[#F9F9F9] pt-[5px] pl-4 space-y-2 md:absolute left-[265px] top-0 subcategory-nested"
											:style="subcategoryPanelStyle"
										>
											<div
												class="subcategory-content moon-bg-dark"
											>
												<li
													v-for="subsubcategory in subcategory.subcategories"
													:key="subsubcategory.id"
												>
													<div
														@click="
															handleSubcategoryClick(
																subsubcategory,
																category
															)
														"
														class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC]"
													>
														<span
															v-html="
																formatCategoryName(
																	subsubcategory.name
																)
															"
															class="whitespace-pre-line xl:text-[20px]"
														></span>
													</div>
												</li>
											</div>
										</ul>
									</li>
								</ul>
							</div>
						</div>
					</li>
				</template>
				<template v-if="isMobileView && activeCategoryId">
					<li
						v-if="
							activeCategory &&
							(activeCategory.alias === 'to' ||
								activeCategory.ucats_type === 'to')
						"
					>
						<div v-if="mobileToLevel === 0">
							<div
								v-if="toLoading"
								class="flex items-center justify-center py-8"
							>
								<BaseLoader
									size="medium"
									show-text
									text="Загрузка..."
								/>
							</div>
							<ul class="pt-[5px] pl-2 md:pl-4 space-y-2">
								<li v-for="mark in toMarks" :key="mark.id">
									<div
										@click="selectToMark(mark)"
										class="flex items-center py-3 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC] w-full"
									>
										<span
											class="whitespace-pre-line xl:text-[20px]"
											>{{ mark.name }}</span
										>
										<svg
											width="7"
											height="14"
											viewBox="0 0 7 14"
											fill="none"
											xmlns="http://www.w3.org/2000/svg"
											class="ml-auto fill-[#777]"
										>
											<path
												d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
											/>
										</svg>
									</div>
								</li>
							</ul>
						</div>
						<div v-else-if="mobileToLevel === 1">
							<div
								v-if="toLoading"
								class="flex items-center justify-center py-8"
							>
								<BaseLoader
									size="medium"
									show-text
									text="Загрузка..."
								/>
							</div>
							<ul class="pt-[5px] pl-2 md:pl-4 space-y-2">
								<li v-for="model in toModels" :key="model.id">
									<div
										@click="selectToModel(model)"
										class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC] w-full"
									>
										<span
											class="whitespace-pre-line xl:text-[20px]"
											>{{ model.name }}</span
										>
										<svg
											width="7"
											height="14"
											viewBox="0 0 7 14"
											fill="none"
											xmlns="http://www.w3.org/2000/svg"
											class="ml-auto fill-[#777]"
										>
											<path
												d="M5.80367 7L0.145331 1.33072C0.0987453 1.28503 0.0619154 1.23079 0.0369725 1.17113C0.0120296 1.11148 -0.000531673 1.04759 1.71661e-05 0.983172C0.000566483 0.918751 0.014214 0.855077 0.0401702 0.795833C0.0661259 0.736589 0.103875 0.682952 0.151233 0.638025C0.198592 0.593099 0.254618 0.557775 0.316071 0.534098C0.377524 0.510422 0.443184 0.498862 0.509249 0.500088C0.575315 0.501315 0.640474 0.515303 0.700959 0.541243C0.761443 0.567183 0.816049 0.60456 0.861619 0.651211L6.85845 6.66025C6.94921 6.7512 7 6.8731 7 7C7 7.1269 6.94921 7.2488 6.85845 7.33975L0.861619 13.3488C0.816049 13.3954 0.761443 13.4328 0.700959 13.4588C0.640474 13.4847 0.575315 13.4987 0.509249 13.4999C0.443184 13.5011 0.377524 13.4896 0.316071 13.4659C0.254618 13.4422 0.198592 13.4069 0.151233 13.362C0.103875 13.317 0.0661259 13.2634 0.0401702 13.2042C0.014214 13.1449 0.000566483 13.0812 1.71661e-05 13.0168C-0.000531673 12.9524 0.0120296 12.8885 0.0369725 12.8289C0.0619154 12.7692 0.0987453 12.715 0.145331 12.6693L5.80367 7Z"
											/>
										</svg>
									</div>
								</li>
							</ul>
						</div>
						<div v-else-if="mobileToLevel === 2">
							<div
								v-if="toLoading"
								class="flex items-center justify-center py-8"
							>
								<BaseLoader
									size="medium"
									show-text
									text="Загрузка..."
								/>
							</div>
							<ul class="pt-[5px] pl-2 md:pl-4 space-y-2">
								<li
									v-for="modelType in toModelTypes"
									:key="modelType.id"
									class="mx-2"
								>
									<div
										@click="
											handleToModelTypeClick(modelType)
										"
										class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC]"
									>
										<span
											class="whitespace-pre-line break-words xl:text-[20px]"
										>
											{{
												modelType.display_name ||
												modelType.name
											}}
										</span>
									</div>
								</li>
							</ul>
						</div>
					</li>
					<li
						v-else-if="
							activeCategory &&
							activeCategory.subcategories.length > 0
						"
					>
						<div
							v-if="toLoading"
							class="flex items-center justify-center py-8"
						>
							<BaseLoader
								size="medium"
								show-text
								text="Загрузка..."
							/>
						</div>
						<div class="subcategory-content">
							<ul class="pt-[5px] pl-2 md:pl-4 space-y-2">
								<li
									v-for="subcategory in activeCategory.subcategories"
									:key="subcategory.id"
								>
									<div
										@click="
											handleSubcategoryClick(
												subcategory,
												activeCategory
											)
										"
										class="flex items-center py-2 px-4 hover:bg-gray-100 cursor-pointer hover:text-[#0A49BC] w-full"
									>
										<span
											v-html="
												formatCategoryName(
													subcategory.name
												)
											"
											class="whitespace-pre-line xl:text-[20px]"
										></span>
									</div>
								</li>
							</ul>
						</div>
					</li>
				</template>
			</ul>
		</div>
	</div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed, nextTick, onUnmounted, watch } from "vue";
import { useRouter } from "vue-router";
import { useCatalog, useStandardCatalog } from "@/shared/composables";
import { formatCategoryName, getCategoryPath } from "@/shared/utils";
import { getToCatalog } from "@/shared/api/catalog";
import { BaseLoader } from "@/shared/ui";
import type { ICatalogItem } from "@/shared/types";
import type {
	IToCatalogMark,
	IToCatalogModel,
	IToCatalogModelType,
} from "@/shared/types/catalog";
import CatalogMenuFilter from "./CatalogMenuFilter.vue";

const props = defineProps({
	isStandardCatalog: {
		type: Boolean,
		default: false,
	},
});

const ucatsCatalog = useCatalog(true);
const standardCatalog = useStandardCatalog(true);

const catalogItems = computed(() => {
	return props.isStandardCatalog
		? standardCatalog.catalogItems.value
		: ucatsCatalog.catalogItems.value;
});

const loading = computed(() => {
	return props.isStandardCatalog
		? standardCatalog.loading.value
		: ucatsCatalog.loading.value;
});

const error = computed(() => {
	return props.isStandardCatalog
		? standardCatalog.error.value
		: ucatsCatalog.error.value;
});

const loadCatalog = async () => {
	if (props.isStandardCatalog) {
		await standardCatalog.loadCatalog();
	} else {
		await ucatsCatalog.loadCatalog();
	}

	await nextTick();
	updateCategoryBlockHeight();
};

const router = useRouter();

const activeCategoryId = ref<number | string | null>(null);
const expandedSubcategories = ref<Set<number | string>>(new Set());
const mainCategoryBlock = ref<HTMLElement>();
const categoryBlockHeight = ref<number>(460);

const mobileToLevel = ref(0);
const mobileToBreadcrumbs = ref<string[]>([]);

const toLoading = ref(false);
const toMarks = ref<IToCatalogMark[]>([]);
const selectedToMark = ref<IToCatalogMark | null>(null);
const selectedToModel = ref<IToCatalogModel | null>(null);
const toModels = ref<IToCatalogModel[]>([]);
const toModelTypes = ref<IToCatalogModelType[]>([]);

const subcategoryPanelStyle = computed(() => ({
	height: `${categoryBlockHeight.value}px`,
	minHeight: `${categoryBlockHeight.value}px`,
	maxHeight: `${categoryBlockHeight.value}px`,
	zIndex: 10,
}));

const selectToMark = async (mark: IToCatalogMark) => {
	selectedToMark.value = mark;
	mobileToBreadcrumbs.value = [mark.name];
	mobileToLevel.value = 1;
	await loadToModels(mark);
};

const selectToModel = async (model: IToCatalogModel) => {
	selectedToModel.value = model;
	mobileToBreadcrumbs.value = [selectedToMark.value?.name || "", model.name];
	mobileToLevel.value = 2;
	await loadToModelTypes(model);
};

const activeCategory = computed(() => {
	return catalogItems.value.find(
		(item) => item.id === activeCategoryId.value
	);
});

const isMobileView = ref(false);

const checkMobileView = () => {
	isMobileView.value = window.innerWidth < 768;
};

const close = () => {
	activeCategoryId.value = null;
	isActive.value = false;
	expandedSubcategories.value.clear();
	mobileToLevel.value = 0;
	mobileToBreadcrumbs.value = [];
	selectedToMark.value = null;
	selectedToModel.value = null;
	toModels.value = [];
	toModelTypes.value = [];
};

const toggleParts = () => {
	isActive.value = true;

	if (isMobileView.value) {
		activeCategoryId.value = null;
		expandedSubcategories.value.clear();
		return;
	}
	expandedSubcategories.value.clear();
};

const updateCategoryBlockHeight = async () => {
	await nextTick();
	if (mainCategoryBlock.value) {
		const height = mainCategoryBlock.value.offsetHeight;
		if (height > 0) {
			categoryBlockHeight.value = Math.max(height, 460);
		}
	}
};

const toggleCategory = async (category: ICatalogItem) => {
	isActive.value = false;

	if (isMobileView.value) {
		isActive.value = false;
	}

	if (activeCategoryId.value === category.id) {
		activeCategoryId.value = null;
		expandedSubcategories.value.clear();
		return;
	}

	activeCategoryId.value = category.id;
	expandedSubcategories.value.clear();

	if (category.alias === "to" || category.ucats_type === "to") {
		toMarks.value = [];
		selectedToMark.value = null;
		selectedToModel.value = null;
		toModels.value = [];
		toModelTypes.value = [];

		try {
			toLoading.value = true;
			const response = await getToCatalog({});

			if (response.success && response.data && response.data.length > 0) {
				toMarks.value = response.data.map((mark: any) => ({
					...mark,
					to_mark_id:
						mark.to_mark_id ||
						mark.id?.toString().replace("to_mark_", "") ||
						mark.id,
				}));
			}
		} catch (error) {
			console.error(
				"Ошибка при загрузке марок ТО в toggleCategory:",
				error
			);
		} finally {
			toLoading.value = false;
		}
	} else {
		toMarks.value = [];
		selectedToMark.value = null;
		selectedToModel.value = null;
		toModels.value = [];
		toModelTypes.value = [];
	}

	updateCategoryBlockHeight();
};

const toggleSubcategory = (subcategory: ICatalogItem) => {
	if (expandedSubcategories.value.has(subcategory.id)) {
		expandedSubcategories.value.delete(subcategory.id);
	} else {
		expandedSubcategories.value.add(subcategory.id);
	}
};

const loadToMarks = async () => {
	try {
		toLoading.value = true;
		if (catalogItems.value.length === 0) {
			await loadCatalog();
		}

		const toCatalog = catalogItems.value.find(
			(item: ICatalogItem) =>
				(item.alias === "to" || item.ucats_type === "to") &&
				item.published
		);

		if (
			toCatalog &&
			toCatalog.subcategories &&
			toCatalog.subcategories.length > 0
		) {
			toMarks.value = toCatalog.subcategories.map((mark: any) => ({
				...mark,
				to_mark_id:
					mark.to_mark_id ||
					mark.id.toString().replace("to_mark_", ""),
			}));
		} else {
			try {
				const response = await getToCatalog({});

				if (
					response.success &&
					response.data &&
					response.data.length > 0
				) {
					toMarks.value = response.data.map((mark: any) => ({
						...mark,
						to_mark_id:
							mark.to_mark_id ||
							mark.id?.toString().replace("to_mark_", "") ||
							mark.id,
					}));
					return;
				}
			} catch (error) {
				console.error("Ошибка get_to_catalog:", error);
			}
		}
	} catch (err) {
		console.error("Ошибка загрузки марок ТО:", err);
	} finally {
		toLoading.value = false;
	}
};

const loadToModels = async (mark: IToCatalogMark) => {
	try {
		toLoading.value = true;

		toModels.value = [];
		toModelTypes.value = [];
		selectedToModel.value = null;

		const markId =
			mark.to_mark_id || mark.id.toString().replace("to_mark_", "");

		const response = await getToCatalog({
			mark_id: markId,
			include_types: false,
		});

		if (response.success && response.data.length > 0) {
			if (
				response.data[0] &&
				"models" in response.data[0] &&
				Array.isArray(response.data[0].models)
			) {
				const markData = response.data[0] as any;
				toModels.value = markData.models.map((model: any) => ({
					...model,
					to_model_id:
						model.to_model_id ||
						model.id.toString().replace("to_model_", ""),
				}));
			} else if (
				response.data[0] &&
				response.data[0].id &&
				typeof response.data[0].id === "string" &&
				response.data[0].id.startsWith("to_model_")
			) {
				toModels.value = response.data.map((model: any) => ({
					...model,
					to_model_id:
						model.to_model_id ||
						model.id.toString().replace("to_model_", ""),
				}));
			}
		} else {
			console.log("Ошибка загрузки моделей или пустой ответ");
		}
	} catch (err) {
		console.error("Ошибка загрузки моделей ТО:", err);
	} finally {
		toLoading.value = false;
	}
};

const loadToModelTypes = async (model: IToCatalogModel) => {
	try {
		toLoading.value = true;

		toModelTypes.value = [];

		if (!selectedToMark.value) {
			console.error("Не выбрана марка для загрузки комплектаций");
			return;
		}

		const markId =
			selectedToMark.value.to_mark_id ||
			selectedToMark.value.id.toString().replace("to_mark_", "");
		const modelId =
			model.to_model_id || model.id.toString().replace("to_model_", "");

		const response = await getToCatalog({
			mark_id: markId,
			model_id: modelId,
			include_models: false,
		});

		if (response.success && response.data.length > 0) {
			if (
				response.data[0] &&
				"models" in response.data[0] &&
				Array.isArray(response.data[0].models)
			) {
				const markData = response.data[0] as any;
				if (markData.models && markData.models.length > 0) {
					const modelData = markData.models[0];
					if (modelData.model_types) {
						toModelTypes.value = modelData.model_types.map(
							(type: any) => ({
								...type,
								to_type_id:
									type.to_type_id ||
									type.id.toString().replace("to_type_", ""),
							})
						);
					}
				}
			} else if (
				response.data[0] &&
				response.data[0].id &&
				typeof response.data[0].id === "string" &&
				response.data[0].id.startsWith("to_type_")
			) {
				toModelTypes.value = response.data.map((type: any) => ({
					...type,
					to_type_id:
						type.to_type_id ||
						type.id.toString().replace("to_type_", ""),
				}));
			}

			if (toModelTypes.value.length === 0) {
				console.log("Нет комплектаций для модели", model.name);
			}
		} else {
			console.log("Ошибка загрузки комплектаций или пустой ответ");
		}
	} catch (err) {
		console.error("Ошибка загрузки комплектаций ТО:", err);
	} finally {
		toLoading.value = false;
	}
};

const toggleToMark = async (mark: IToCatalogMark) => {
	if (selectedToMark.value?.id === mark.id) {
		selectedToMark.value = null;
		toModels.value = [];
		selectedToModel.value = null;
		toModelTypes.value = [];
		return;
	}

	selectedToMark.value = mark;
	selectedToModel.value = null;
	toModelTypes.value = [];

	await loadToModels(mark);
};

const toggleToModel = async (model: IToCatalogModel) => {
	if (selectedToModel.value?.id === model.id) {
		selectedToModel.value = null;
		toModelTypes.value = [];
		return;
	}

	selectedToModel.value = model;

	await loadToModelTypes(model);
};

const handleToModelTypeClick = (modelType: IToCatalogModelType) => {
	if (!selectedToMark.value || !selectedToModel.value) return;

	const markId =
		selectedToMark.value.to_mark_id ||
		selectedToMark.value.id.toString().replace("to_mark_", "");
	const modelId =
		selectedToModel.value.to_model_id ||
		selectedToModel.value.id.toString().replace("to_model_", "");
	const typeId =
		modelType.to_type_id || modelType.id.toString().replace("to_type_", "");

	router.push({
		name: "ToCatalogProducts",
		query: {
			to_mark_id: markId,
			to_model_id: modelId,
			to_type_id: typeId,
			limit: "8",
		},
	});
};

const handleCategoryClick = async (category: ICatalogItem) => {
	if (category.alias === "to" || category.ucats_type === "to") {
		activeCategoryId.value = category.id;
		expandedSubcategories.value.clear();
		await loadToMarks();
		updateCategoryBlockHeight();
	} else {
		navigateToCategory(category);
	}
};

const handleSubcategoryClick = async (
	subcategory: ICatalogItem,
	parentCategory: ICatalogItem
) => {
	navigateToCategory(subcategory, parentCategory);
};

const navigateToCategory = (
	category: ICatalogItem,
	parentCategory?: ICatalogItem
) => {
	if (props.isStandardCatalog) {
		router.push(getCategoryPath(category, parentCategory, true));
	} else {
		router.push(getCategoryPath(category, parentCategory));
	}
	close();
};

onMounted(async () => {
	await loadCatalog();

	updateCategoryBlockHeight();

	checkMobileView();
	window.addEventListener("resize", checkMobileView);

	if (router.currentRoute.value.name === "CatalogCategoriesTO") {
		const toCategory = catalogItems.value.find(
			(item) => item.alias === "to" || item.ucats_type === "to"
		);
		if (toCategory) {
			await handleCategoryClick(toCategory);
		}
	}
});

onUnmounted(() => {
	window.removeEventListener("resize", checkMobileView);
});

watch(
	[catalogItems, () => router.currentRoute.value.name],
	async ([items, routeName]) => {
		await nextTick();
		updateCategoryBlockHeight();

		if (
			routeName === "CatalogCategoriesTO" &&
			items.length > 0 &&
			!activeCategoryId.value
		) {
			const toCategory = items.find(
				(item) => item.alias === "to" || item.ucats_type === "to"
			);
			if (toCategory) {
				await handleCategoryClick(toCategory);
			}
		}
	}
);

watch(
	catalogItems,
	async () => {
		await nextTick();
		updateCategoryBlockHeight();
	},
	{ deep: true }
);

const isActive = ref(false);
</script>

<style scoped>
.subcategory-panel {
	overflow: hidden;
}

.subcategory-content {
	height: 100%;
	overflow-y: auto;
	overflow-x: hidden;
	width: 100%;
	width: clamp(300px, 80vw, 1150px);
	@media (max-width: 1700px) {
		max-width: 840px;
	}
	@media (max-width: 1440px) {
		max-width: 872px;
	}
	@media (max-width: 1280px) {
		max-width: 800px;
	}
	@media (max-width: 1190px) {
		max-width: 700px;
	}
	@media (max-width: 1090px) {
		max-width: 650px;
	}
	@media (max-width: 1016px) {
		max-width: 625px;
	}
	@media (max-width: 980px) {
		max-width: 600px;
	}
	@media (max-width: 951px) {
		max-width: 575px;
	}
	@media (max-width: 915px) {
		max-width: 550px;
	}
	@media (max-width: 860px) {
		max-width: 500px;
	}
	@media (max-width: 830px) {
		max-width: 470px;
	}
	@media (max-width: 790px) {
		max-width: 455px;
	}
	@media (max-width: 770px) {
		max-width: 435px;
	}
	@media (max-width: 576px) {
		max-width: 100%;
	}
}

.subcategory-nested {
	overflow: hidden;
	z-index: 20;
}

.subcategory-nested .subcategory-content {
	height: 100%;
	overflow-y: auto;
	overflow-x: hidden;
}

.subcategory-content::-webkit-scrollbar {
	width: 6px;
}

.subcategory-content::-webkit-scrollbar-track {
	background: transparent;
}

.subcategory-content::-webkit-scrollbar-thumb {
	background: #ccc;
	border-radius: 3px;
}

.subcategory-content::-webkit-scrollbar-thumb:hover {
	background: #999;
}
</style>
