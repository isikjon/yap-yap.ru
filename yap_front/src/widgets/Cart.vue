<template>
    <div class="x-ident">
        <h1 class="title text-[25px] md:text-[50px] mt-[18px] md:mt-[35px] mb-[50px]">Корзина</h1>
    </div>
    
    <!-- Состояние загрузки -->
    <div v-if="cartLoading" class="x-ident flex justify-center items-center py-[100px]">
        <BaseLoader size="large" show-text text="Загрузка корзины..." />
    </div>
    
    <!-- Ошибка загрузки -->
    <div v-else-if="cartError" class="x-ident text-center py-[100px]">
        <div class="text-red-500 text-[18px] mb-[20px]">{{ cartError }}</div>
        <button @click="() => fetchCartInfo(false)" class="bg-[#0A49BC] hover:bg-[#083FA4] text-white px-[20px] py-[10px] rounded-[10px]">
            Попробовать снова
        </button>
    </div>
    
    <!-- Пустая корзина -->
    <div v-else-if="!cartItems.length" class="x-ident text-center py-[100px]">
        <div class="text-[#777] text-[18px] mb-[20px]">Корзина пуста</div>
        <RouterLink to="/catalog_categories" class="bg-[#0A49BC] hover:bg-[#083FA4] text-white px-[20px] py-[10px] rounded-[10px] inline-block">
            Перейти в каталог
        </RouterLink>
    </div>
    
    <!-- Содержимое корзины -->
    <div v-else class="x-ident">
        <div class="lg:flex">
            <div class="flex-[1_0_calc(100%-285px)] cart-main-content">
                <div v-for="item in cartItems" :key="item.cart_id" class="md:flex relative justify-between border-b border-b-[#C9C9C9] mb-[25px]">
                    <div class="flex mb-[15px] md:mb-[25px]">
                        <img :src="getItemImage(item)"
                            :alt="item.name"
                            @error="(e) => (e.target as HTMLImageElement).src = '/images/product-2.png'"
                            class="w-[65px] h-[65px] md:w-[77px] md:h-[77px] rounded-[15px] mr-[13px] md:mr-[24px] object-cover" />
                        <div class="md:w-[280px] text-[12px] md:text-[16px] pt-[8px] md:pt-[0px]">
                            <span class="text-[14px] md:text-[18px] font-bold">{{ item.manufacturer }} • {{ item.article }}</span><br>
                            <span class="text-[#777]">{{ item.name }}</span>
                        </div>
                    </div>
                    <div class="flex mb-[25px] md:mb-0">
                        <div class="flex md:mr-[-30px] ml-[80px] md:ml-0">
                            <button
                                @click="decrementQuantity(item, $event)"
                                :disabled="itemsLoading.has(item.cart_id) || item.count <= 1"
                                type="button"
                                class="w-8 h-8 my-[3px] mr-[10px] hover:opacity-[0.6] rounded-md border border-gray-300 text-xl font-bold flex items-center justify-center hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                <BaseLoader v-if="itemsLoading.has(item.cart_id)" size="small" image-class="w-4 h-4" />
                                <span v-else>-</span>
                            </button>
                            <span class="mx-2 my-[3px] text-lg">{{ item.count }}</span>
                            <button
                                @click="incrementQuantity(item, $event)"
                                :disabled="itemsLoading.has(item.cart_id)"
                                type="button"
                                class="w-8 h-8 ml-[10px] my-[3px] mr-[15px] hover:opacity-[0.6] rounded-md border border-gray-300 text-xl font-bold flex items-center justify-center hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                                <BaseLoader v-if="itemsLoading.has(item.cart_id)" size="small" image-class="w-4 h-4" />
                                <span v-else>+</span>
                            </button>
                        </div>
                        <div class="ml-0 md:ml-[75px] relative mt-[-5px] md:mt-0">
                            <div class="text-[16px] md:text-[18px] font-bold absolute top-[18px] whitespace-nowrap">
                                {{ item.total_price_formatted }}
                            </div>
                            <div class="text-[10px] md:text-[14px] text-[#777]">
                                {{ item.price_formatted }} за шт.
                            </div>
                        </div>
                        <svg width="24" height="24" class="ml-[70px] absolute top-0 right-0 md:static cursor-pointer"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                            @click="removeItem(item)"
                            :class="{ 'opacity-50 cursor-not-allowed': itemsLoading.has(item.cart_id) }">
                            <path v-if="!itemsLoading.has(item.cart_id)"
                                d="M6.4 19L5 17.6L10.6 12L5 6.4L6.4 5L12 10.6L17.6 5L19 6.4L13.4 12L19 17.6L17.6 19L12 13.4L6.4 19Z"
                                fill="#0A49BC" />
                            <BaseLoader v-else size="small" image-class="w-6 h-6" />
                        </svg>
                    </div>
                </div>

                <div class="flex items-center mb-[35px]">
                    <span class="text-[#777]">Сумма заказа:</span>
                    <span class="text-[21px] font-bold mx-[15px]">{{ cartTotalSumFormatted }}</span>
                    <span class="text-[#777] text-[14px]">({{ cartTotalItems }} {{ cartTotalItems === 1 ? 'товар' : cartTotalItems < 5 ? 'товара' : 'товаров' }})</span>
                </div>
                <div class="title text-[18px] md:text-[25px] mb-[20px] pt-[18px] md:pt-0">Доставка</div>
                <div class="w-[290px] min-w-[100%] overflow-scroll md:overflow-auto min-h-[48px] relative">

                    <ul
                        class="flex gap-1 md:gap-3 mb-[15px] whitespace-nowrap absolute md:static text-[12px] md:text-[16px]">
                        <li v-for="(category, index) in categories" :key="index"
                            :class="{ 'bg-[#0A49BC] text-white': selectedCategory === category, 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-white': selectedCategory !== category }"
                            class="rounded-[20px] mr-[10px]">
                            <button class="p-[5px_13px] md:p-[10px_18px]" @click="handleCategorySelect(category)">{{
                                category }}</button>
                        </li>
                    </ul>


                </div>

                <div class="flex flex-col md:flex-row md:mt-[30px] mt-[10px]">
                    <!-- Блок офисов - показываем только для самовывоза -->
                    <div v-if="shouldShowOffices"
                        class="order-2 md:order-[-1] bg-[#fff] h-[auto] md:h-[329px] w-[290px] min-w-[100%] md:w-[270px] md:min-w-[270px] overflow-scroll">
                        
                        <!-- Индикатор загрузки -->
                        <div v-if="deliveryLoading" class="flex justify-center items-center h-[200px]">
                            <BaseLoader size="large" show-text text="Загрузка точек доставки..." />
                        </div>
                        
                        <!-- Ошибка загрузки -->
                        <div v-else-if="deliveryError" class="p-4 text-center text-red-500">
                            {{ deliveryError }}
                        </div>
                        
                        <!-- Список офисов -->
                        <div v-else class="flex md:block w-[550px] md:w-full mt-[10px] md:mt-[0]">
                            <!-- Показываем офисы -->
                            <div 
                                v-for="office in filteredOffices" 
                                :key="office.id"
                                @click="handleOfficeSelect(office.id)"
                                :class="{ 'bg-[#F5F5F5]': selectedOffice?.id === office.id, 'bg-white hover:bg-gray-50': selectedOffice?.id !== office.id }"
                                class="p-[10px] md:p-[16px] w-[150px] md:w-full cursor-pointer border-b border-gray-200 last:border-b-0"
                            >
                                <div class="text-[#000] font-bold md:text-[16px] text-[14px]">
                                    {{ office.name }}
                                </div>
                                <div class="text-[12px] md:text-[14px] text-gray-600 mt-1">
                                    {{ office.address }}
                                </div>
                                <!-- <span class="md:text-[16px] text-[14px]">
                                    21 марта
                                </span><br> -->
                                <span class="text-[#777] text-[12px] md:text-[14px]">
                                    {{ office.work_hours }}
                                </span>
                            </div>
                            
                            <!-- Если нет офисов для отображения -->
                            <div v-if="filteredOffices.length === 0" class="p-4 text-center text-gray-500">
                                Нет доступных офисов
                            </div>
                        </div>
                    </div>
                    
                    <!-- Карта - показываем только для НЕ СДЭК доставки -->
                    <div v-if="selectedMode?.handler !== 'sdek'" 
                         :class="shouldShowOffices ? 'relative w-full md:w-[calc(100%-270px)] overflow-hidden' : 'relative w-full overflow-hidden'">
                        <div class="w-full" style="position:relative;overflow:hidden;"><a
                                href="https://yandex.ru/maps/971/taganrog/?utm_medium=mapframe&utm_source=maps"
                                style="color:#eee;font-size:12px;position:absolute;top:0px;">Таганрог</a><a
                                href="https://yandex.ru/maps/971/taganrog/?ll=38.938057%2C47.213819&utm_medium=mapframe&utm_source=maps&z=15.57"
                                style="color:#eee;font-size:12px;position:absolute;top:14px;">Яндекс Карты</a><iframe
                                :src="mapUrl" width="100%"
                                class="h-[194px] md:h-[329px]" frameborder="1" allowfullscreen="true"
                                style="position:relative;"></iframe></div>
                        <div v-if="selectedOffice"
                            class="hidden md:block cursor-pointer absolute w-[270px] top-[10px] left-[100px] z-100 bg-[#F5F5F5] p-[15px] shadow-[0_0_3px_3px_#ccc]">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" class="absolute top-[5px] right-[5px]">
                                <path
                                    d="M6.4 19L5 17.6L10.6 12L5 6.4L6.4 5L12 10.6L17.6 5L19 6.4L13.4 12L19 17.6L17.6 19L12 13.4L6.4 19Z"
                                    fill="#0A49BC" />
                            </svg>
                            <div class="font-bold text-[16px]">
                                {{ selectedOffice.name }}
                            </div>
                            <div>
                                <div class="text-[12px] text-gray-600 mb-2">
                                    {{ selectedOffice.address }}
                                </div>
                                <span class="text-[#777]">{{ selectedOffice.work_hours }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-[#F5F5F5] p-[15px] mt-[15px] rounded-[10px] hidden md:block">
                    <div class="text-[#1B1B1B] mb-[10px]">
                        Доставка: <span class="text-[#777]">{{ selectedMode?.name }}</span>
                    </div>
                    
                    <!-- Информация о выбранном пункте СДЭК -->
                    <div v-if="selectedMode?.handler === 'sdek' && selectedSdekPoint" class="text-[#1B1B1B] mb-[10px]">
                        Пункт выдачи: <span class="text-[#777]">{{ selectedSdekPoint.point_name }}</span>
                    </div>
                    
                    <div v-if="selectedMode?.handler === 'sdek' && selectedSdekPoint" class="text-[#1B1B1B] mb-[10px]">
                        Адрес: <span class="text-[#777]">{{ selectedSdekPoint.address }}</span>
                    </div>
                    
                    <div v-if="selectedMode?.handler === 'sdek' && selectedSdekPoint" class="text-[#1B1B1B]">
                        Время работы: <span class="text-[#777]">{{ selectedSdekPoint.work_time }}</span>
                    </div>
                    
                    <!-- <div class="text-[#1B1B1B] mb-[10px]">
                        Готовность заказа: <span class="text-[#777]">{{ selectedOfficeFormatted?.formattedDate }}</span>
                    </div>
                    <div class="text-[#1B1B1B]">
                        Стоимость доставки: <span class="text-[#777]">{{ selectedOfficeFormatted?.formattedPrice }}</span>
                    </div> -->
                </div>

                <!-- СДЭК виджет - показывается только для СДЭК доставки -->
                <div v-if="selectedMode?.handler === 'sdek'" class="mt-[20px]">
                    <div class="title text-[18px] md:text-[25px] mb-[20px]">Выберите пункт выдачи СДЭК</div>
                    
                    <SdekWidget 
                        :settings="sdekSettings"
                        @point-selected="onSdekPointSelected"
                        @widget-ready="onSdekWidgetReady"
                    />
                    
                </div>

                <div class="md:flex md:pt-[37px] pt-[67px] justify-between">
                    <div class="md:w-[300px] md:w-[387px] pr-[20px]">
                        <div class="title md:text-[25px] text-[18px] mb-[20px]">Получатель</div>
                        <input 
                            ref="nameInput"
                            type="text" 
                            v-model="customerName"
                            @input="clearFieldError('name')"
                            placeholder="Иван Иванов"
                            :class="[
                                'w-full p-[5px_10px] mb-[15px] md:mb-[30px] border-b',
                                fieldErrors.name 
                                    ? 'border-b-red-500' 
                                    : 'border-b-[#808080]'
                            ]" 
                        />
                        <input 
                            ref="phoneInput"
                            type="tel" 
                            v-model="formattedPhone"
                            @input="handlePhoneInput($event); clearFieldError('phone')"
                            placeholder="+7 (900) 123-45-67"
                            :class="[
                                'w-full p-[5px_10px] mb-[15px] md:mb-[30px] border-b',
                                fieldErrors.phone 
                                    ? 'border-b-red-500' 
                                    : 'border-b-[#808080]'
                            ]" 
                        />
                        <input 
                            ref="emailInput"
                            type="email" 
                            v-model="customerEmail"
                            @input="clearFieldError('email')"
                            placeholder="email@example.com (необязательно)"
                            :class="[
                                'w-full p-[5px_10px] mb-[15px] md:mb-[30px] border-b',
                                fieldErrors.email 
                                    ? 'border-b-red-500' 
                                    : 'border-b-[#808080]'
                            ]" 
                        />
                        <textarea 
                            v-model="customerComment"
                            placeholder="Комментарий к заказу (необязательно)"
                            class="w-full p-[5px_10px] mb-[15px] md:mb-[30px] border-b border-b-[#808080] resize-none h-[60px]" 
                        ></textarea>
                        
                        <!-- Поле адреса доставки - показывается только для доставки -->
                        <div v-if="shouldShowDeliveryAddress">
                            <input 
                                ref="deliveryAddressInput"
                                type="text" 
                                v-model="deliveryAddress"
                                @input="handleDeliveryAddressChange"
                                placeholder="Введите адрес доставки"
                                class="w-full p-[5px_10px] border-b border-b-[#808080]" 
                            />
                        </div>
                        
                        <!-- Чекбокс согласия -->
                        <div class="flex items-center mt-[20px] mb-[15px]">
                            <div class="relative flex-shrink-0">
                                <div 
                                    @click="toggleAgreement"
                                    :class="[
                                        'w-5 h-5 border-2 rounded cursor-pointer flex items-center justify-center mr-3',
                                        agreementAccepted 
                                            ? 'bg-[#0A49BC] border-[#0A49BC]' 
                                            : fieldErrors.agreement 
                                                ? 'bg-white border-red-500' 
                                                : 'bg-white border-[#808080]'
                                    ]"
                                >
                                    <svg v-if="agreementAccepted" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <input 
                                    type="checkbox" 
                                    id="agreement"
                                    v-model="agreementAccepted"
                                    @change="setUsersAgreement(agreementAccepted); clearFieldError('agreement')"
                                    class="sr-only"
                                />
                            </div>
                            <label ref="agreementLabel" for="agreement" class="text-[14px] text-[#777] cursor-pointer leading-5">
                                Я соглашаюсь с условиями 
                                <a href="#" class="text-[#0A49BC] underline">пользовательского соглашения</a>
                                и 
                                <a href="#" class="text-[#0A49BC] underline">политикой конфиденциальности</a>
                            </label>
                        </div>
                    </div>
                    <div class="md:w-[calc(100%-407px)]">
                        <div class="title md:text-[25px] text-[18px] mb-[28px] md:mb-[20px] md:mt-[0px] mt-[53px]">
                            Оплата</div>
                        <div class=" w-full md:flex">
                            <div
                                @click="handlePaymentMethodSelect('card')"
                                :class="{ 'bg-[#0A49BC] text-white': selectedPaymentMethod === 'card', 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC]': selectedPaymentMethod !== 'card' }"
                                class="flex p-[25px] w-full md:w-[212px] md:mr-[40px] rounded-[10px] whitespace-nowrap mb-[20px] md:mb-[0] cursor-pointer hover:opacity-80">
                                <svg width="33" height="25" class="mr-[15px]" viewBox="0 0 33 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1.875 7.625H31.125M8.375 14.125H13.25M1.875 1.125H31.125V20.625C31.125 21.487 30.7826 22.3136 30.1731 22.9231C29.5636 23.5326 28.737 23.875 27.875 23.875H5.125C4.26305 23.875 3.4364 23.5326 2.8269 22.9231C2.21741 22.3136 1.875 21.487 1.875 20.625V1.125Z"
                                        :stroke="selectedPaymentMethod === 'card' ? '#ffffff' : '#0A49BC'" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Картой онлайн
                            </div>
                            <div
                                @click="handlePaymentMethodSelect('sbp')"
                                :class="{ 'bg-[#0A49BC] text-white': selectedPaymentMethod === 'sbp', 'moon-bg-dark bg-[#fff] border border-[#C9C9C9] text-black': selectedPaymentMethod !== 'sbp' }"
                                class="flex items-center p-[5px_20px] w-full md:w-[217px] md:mr-[40px] rounded-[10px] cursor-pointer hover:opacity-80">
                                <img src="/public/images/sbp.png" class="w-[45px] mr-[10px]" />
                                СБП-онлайн
                            </div>
                            <div
                                @click="handlePaymentMethodSelect('tbank')"
                                :class="{ 'bg-[#0A49BC] text-white': selectedPaymentMethod === 'tbank', 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC]': selectedPaymentMethod !== 'tbank' }"
                                class="flex items-center p-[5px_20px] w-full md:w-[217px] rounded-[10px] cursor-pointer hover:opacity-80">
                                <svg width="45" height="25" class="mr-[10px]" viewBox="0 0 45 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="45" height="25" rx="4" fill="#FFDD2D"/>
                                    <path d="M12 8H33M12 12H33M12 16H33" stroke="#000" stroke-width="1.5" stroke-linecap="round"/>
                                    <circle cx="38" cy="8" r="2" fill="#FF6B6B"/>
                                </svg>
                                Т-Банк
                            </div>
                        </div>
                        <div class="pt-[10px] mb-[45px]">
                            Моментальный возврат средств, если товар не подошёл. Сумма покупки не учитывается в месячном
                            лимите СБП на переводы.
                        </div>
                    </div>
                </div>
            </div>


            <div class="w-full md:w-[650px] lg:w-[270px] lg:ml-[10px] mt-[-15px]">
                <!-- <div class="moon-bg-dark lg:bg-[#F5F5F5] lg:p-[20px_20px_30px] rounded-[12px] hidden md:block">
                    <div class="text-[20px]">Есть промокод?</div>
                    <input type="text" class="rounded-[10px] mb-[20px] bg-[#f6f5f5] lg:bg-[#fff] h-[50px] mt-[15px] w-full pl-[30px]"
                        placeholder="Введите код" value="" />
                    <button
                        class="w-full h-[62px] text-[#fff] hover:bg-[#083FA4] uppercase border border-[#0A49BC] rounded-[10px] bg-[#0A49BC] items-center flex justify-center">
                        Применить</button>
                </div> -->

                <div class="title md:text-[25px] text-[18px] my-[20px] lg:hidden">Данные по заказу</div>
                <div
                    class="moon-bg-dark lg:bg-[#F5F5F5] mt-[25px] lg:p-[20px_20px_30px] md:[30px_20px] rounded-[12px] text-[18px] sticky top-[20px] z-10">
                    
                    <!-- Информация о доставке -->
                    <div class="mb-[15px]">
                        <div class="font-semibold">Доставка:</div>
                        <div class="text-[#777] text-[16px] mt-[5px]">
                            {{ selectedMode?.name || 'Не выбрано' }}
                        </div>
                        <div v-if="selectedOffice" class="text-[#777] text-[14px] mt-[2px]">
                            {{ selectedOffice.name }}, {{ selectedOffice.city }}, {{ selectedOffice.address }}
                        </div>
                        <div v-else-if="deliveryAddress.trim()" class="text-[#777] text-[14px] mt-[2px]">
                            {{ 'Адрес: ' + deliveryAddress }}
                        </div>
                    </div>

                    <!-- Информация об оплате -->
                    <div class="mb-[15px]">
                        <div class="font-semibold">Оплата:</div>
                        <div class="text-[#777] text-[16px] mt-[5px]">
                            {{ paymentMethodName }}
                        </div>
                    </div>

                    <!-- Сумма заказа -->
                    <div class="text-[#777] text-[16px] flex justify-between pt-[5px]">
                        {{ cartTotalItems }} {{ cartTotalItems === 1 ? 'товар' : cartTotalItems < 5 ? 'товара' : 'товаров' }} 
                        <span class="text-[#1B1B1B]">{{ cartTotalSumFormatted }}</span>
                    </div>
                    
                    <!-- Итого -->
                    <div class="title flex justify-between text-[18px] mt-[15px] md:mt-0 md:text-[20px] font-bold pt-[5px] mb-[20px] md:mb-0">
                        Итого:
                        <span>{{ cartTotalSumFormatted }}</span>
                    </div>
                    <span v-if="!promo" class="text-[#0A49BC] inline-block text-[14px] border-b border-dashed border-#0A49BC mb-[15px] md:hidden" @click="promo = true">Ввести промокод</span>
                    <div v-if="promo">
                        <input type="text" class="h-[39px] text-[14px] mb-[15px] bg-[#F5F5F5] p-[0_15px] w-full rounded-[12px] md:hidden" placeholder="Введите код" value="">
                        <!--<span class="text-[#0A49BC] inline-block m-[0_0_10px] md:hidden">Ваша скидка -500 ₽</span>-->
                    </div>
                    <button
                        @click="handleCheckout"
                        :disabled="checkoutLoading || creatingOrder || !agreementAccepted"
                        class="w-full h-[62px] text-[#fff] uppercase hover:bg-[#083FA4] border border-[#0A49BC] rounded-[10px] bg-[#0A49BC] items-center flex justify-center disabled:opacity-50 disabled:cursor-not-allowed">
                        <BaseLoader v-if="checkoutLoading || creatingOrder" size="small" image-class="w-6 h-6" />
                        <span v-else-if="creatingOrder">Создание заказа...</span>
                        <span v-else-if="checkoutLoading">Проверка данных...</span>
                        <span v-else>Оформить заказ</span>
                    </button>
                    
                    <!-- Ошибки -->
                    <div v-if="checkoutError" class="mt-3 p-3 bg-red-100 border border-red-300 rounded text-red-700 text-sm">
                        {{ checkoutError }}
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Модальное окно подтверждения заказа -->
    <CheckoutConfirmModal
        v-if="showConfirmModal"
        :checkout-summary="checkoutSummary"
        :loading-summary="loadingSummary"
        :creating-order="creatingOrder"
        :error="checkoutError"
        @close="closeConfirmModal"
        @confirm="confirmOrder"
    />

    <!-- Модальное окно оплаты через Т-Банк -->
    <TbankPaymentModal
        v-if="showTbankModal && tbankOrderData"
        :order-data="tbankOrderData"
        @close="closeTbankModal"
        @success="onTbankPaymentSuccess"
    />

</template>
<script setup lang="ts">
import { ref, onMounted, computed, nextTick, watch } from "vue";
import { useDeliveryModes, useCheckout, usePhoneMask, useCookies, useProfile } from "@/shared/composables";
import { useCartStore } from '@/App/store/cart';
import { BaseLoader } from "@/shared/ui";
import type { ICartItem, ISdekPoint, ISdekSettings } from "@/shared/types";
import CheckoutConfirmModal from "./CheckoutConfirmModal.vue";
import TbankPaymentModal from "./TbankPaymentModal.vue";
import { API_CONFIG } from "@/shared/config/api";
import SdekWidget from "./SdekWidget.vue";

const promo = ref(false);


const {
  loading: deliveryLoading,
  error: deliveryError,
  availableModes,
  offices,
  selectedMode,
  selectedOffice,
  isPickupMode,
  fetchDeliveryModes,
  selectMode,
  selectOffice,
  confirmSelection
} = useDeliveryModes();


const cartStore = useCartStore();
const cartLoading = cartStore.loading;
const cartError = cartStore.error;
const cartItems = cartStore.cartItems;
const cartTotalItems = cartStore.cartTotalItems;
const cartTotalSumFormatted = computed(() => {
  return cartStore.cartItems.reduce((sum: number, item: any) => sum + (item.price * item.count), 0)
    .toLocaleString('ru-RU', { style: 'currency', currency: 'RUB' });
});
const fetchCartInfo = cartStore.fetchCartInfo;
const removeCartItem = cartStore.removeCartItem;
const itemsLoading = ref(new Set<number>());

// Для обновления количества товара используйте addProductToCart с updateMode: 'replace'
const updateCartItemQuantity = async (item: any, newQuantity: number): Promise<boolean> => {
  itemsLoading.value.add(item.cart_id);
  try {
    const result = await cartStore.addProductToCart(item, newQuantity, 'replace');
    await cartStore.fetchCartInfo(false);
    return result;
  } catch (e) {
    return false;
  } finally {
    itemsLoading.value.delete(item.cart_id);
  }
};

const {
  loading: checkoutLoading,
  error: checkoutError,
  creatingOrder,
  checkoutSummary,
  loadingSummary,
  validateCheckoutData,
  createOrderFromCart,
  getCheckoutSummaryData,
  clearError: clearCheckoutError,
  clearCheckoutSummary
} = useCheckout();

const {
  userProfile,
  isAuthorized,
  initProfile
} = useProfile();

const categories = computed(() => {
  return availableModes.value.map((mode: any) => mode.name);
});

const selectedCategory = ref('');
const deliveryAddress = ref('');
const selectedPaymentMethod = ref<'card' | 'sbp' | 'tbank'>('card'); // 'card', 'sbp' или 'tbank'

const { setUsersAgreement, getUsersAgreement } = useCookies();

const customerName = ref('');
const customerEmail = ref('');
const customerComment = ref('');
const agreementAccepted = ref(getUsersAgreement());

const { phone, formattedPhone, handleInput: handlePhoneInput, isValidPhone, getCleanPhone } = usePhoneMask();

const fieldErrors = ref({
  name: false,
  phone: false,
  email: false,
  agreement: false
});

const showConfirmModal = ref(false);
const showTbankModal = ref(false);
const tbankOrderData = ref<any>(null);

// СДЭК виджет
const sdekSettings = ref<ISdekSettings>({
  defaultCity: 'Москва',
  cityFrom: 'Москва'
});

// Принудительно устанавливаем Таганрог при монтировании
onMounted(async () => {
  try {
    console.log('🚀 Инициализация корзины...');
    
    // Загружаем способы доставки
    await fetchDeliveryModes();
    
    // Загружаем корзину
    await fetchCartInfo(false);
    
    // Загружаем профиль пользователя
    await initProfile();
    
    // Заполняем данные пользователя
    fillUserData();
    
    // Загружаем настройки СДЭК при монтировании
    await loadSdekSettings();
    
    // ПРИНУДИТЕЛЬНО устанавливаем Москву
    sdekSettings.value = {
      defaultCity: 'Москва',
      cityFrom: 'Москва'
    };
    
    console.log('🏙️ Принудительно установлен город Москва:', sdekSettings.value);
    
    // Теперь используем правильный JavaScript sticky из страницы Cart.vue
    
  } catch (error) {
    console.error('Error in onMounted:', error);
  }
});

const selectedSdekPoint = ref<ISdekPoint | null>(null);

// Sticky поведение теперь через CSS position: fixed

// Простой position fixed через CSS - никакой JavaScript логики не нужно

// Теперь используем чистый CSS sticky - никакого JavaScript не нужно

// Дополнительные данные СДЭК
const sdekOrderReadiness = ref<string | null>(null);
const sdekDeliveryCost = ref<number | null>(null);

// Функции для работы с СДЭК
// Автоматически заполняем адрес доставки при выборе пункта СДЭК
const fillDeliveryAddress = (sdekPoint: ISdekPoint) => {
  console.log('🏠 Попытка заполнить адрес доставки для СДЭК:', sdekPoint);
  
  if (sdekPoint && sdekPoint.address) {
    // Формируем полный адрес: "Пункт выдачи СДЭК: [название пункта], [адрес]"
    const fullAddress = `Пункт выдачи СДЭК: ${sdekPoint.point_name}, ${sdekPoint.address}`;
    
    console.log('📍 Сформированный адрес:', fullAddress);
    console.log('🔍 Ref для поля адреса:', deliveryAddressInput.value);
    
    // Заполняем поле адреса доставки
    if (deliveryAddressInput.value) {
      deliveryAddressInput.value.value = fullAddress;
      // Также обновляем v-model
      deliveryAddress.value = fullAddress;
      console.log('✅ Адрес доставки успешно заполнен:', fullAddress);
    } else {
      console.warn('⚠️ Поле адреса доставки не найдено');
    }
  } else {
    console.warn('⚠️ Нет данных о пункте СДЭК для заполнения адреса');
  }
};

// Обработчик выбора пункта СДЭК
const onSdekPointSelected = async (point: ISdekPoint) => {
  console.log('📍 Выбран пункт СДЭК:', point);
  selectedSdekPoint.value = point;
  
  // Автоматически заполняем адрес доставки
  fillDeliveryAddress(point);
  
  // Получаем детали пункта (готовность и стоимость)
  await getSdekPointDetails(point.point_id);
  
  // Показываем уведомление пользователю
  alert(`✅ Пункт выдачи СДЭК выбран!\n\n📍 Адрес доставки автоматически заполнен:\n${point.point_name}, ${point.address}\n\nПродолжите оформление заказа.`);
  
  // Прокручиваем к форме для удобства
  const formElement = document.querySelector('.md\\:flex.md\\:pt-\\[37px\\]');
  if (formElement) {
    formElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
};

// Получение деталей пункта СДЭК (готовность, стоимость)
const getSdekPointDetails = async (pointId: string) => {
  try {
    // Здесь можно добавить API вызов к СДЭК для получения готовности и стоимости
    // Пока используем заглушки, но в реальности это будет API СДЭК
    
    console.log('Получаем детали для пункта СДЭК:', pointId);
    
    // Имитируем задержку API
    await new Promise(resolve => setTimeout(resolve, 500));
    
    // Заглушки - в реальности это будет от API СДЭК
    sdekOrderReadiness.value = '21 марта'; // Дата готовности заказа
    sdekDeliveryCost.value = 438; // Стоимость доставки в рублях
    
    console.log('Получены детали пункта СДЭК:', {
      pointId,
      readiness: sdekOrderReadiness.value,
      cost: sdekDeliveryCost.value
    });
    
  } catch (error) {
    console.error('Ошибка получения деталей пункта СДЭК:', error);
    sdekOrderReadiness.value = 'Уточняется...';
    sdekDeliveryCost.value = null;
  }
};

const onSdekWidgetReady = () => {
  console.log('СДЭК виджет готов к работе');
};

// Загружаем настройки СДЭК при монтировании
const loadSdekSettings = async () => {
  try {
    console.log('🔄 Загружаем настройки СДЭК...');
    const response = await fetch('/?action=get_sdek_settings');
    const data = await response.json();
    console.log('📡 Ответ API СДЭК настроек:', data);
    
    if (data.success) {
      sdekSettings.value = data.settings;
      console.log('✅ Настройки СДЭК загружены:', sdekSettings.value);
    } else {
      console.warn('⚠️ API вернул ошибку:', data.error);
    }
  } catch (error) {
    console.warn('❌ Не удалось загрузить настройки СДЭК, используем значения по умолчанию:', error);
    // Устанавливаем Москву как fallback
    sdekSettings.value = {
      defaultCity: 'Москва',
      cityFrom: 'Москва'
    };
  }
};

// Refs для полей формы
const nameInput = ref<HTMLInputElement>();
const phoneInput = ref<HTMLInputElement>();
const emailInput = ref<HTMLInputElement>();
const deliveryAddressInput = ref<HTMLInputElement>();
const agreementLabel = ref<HTMLLabelElement>();

const clearFieldError = (field: keyof typeof fieldErrors.value) => {
  fieldErrors.value[field] = false;
};

const toggleAgreement = () => {
  agreementAccepted.value = !agreementAccepted.value;
  setUsersAgreement(agreementAccepted.value);
  clearFieldError('agreement');
};

const scrollToErrorField = (fieldName: string) => {
  nextTick(() => {
    let element: HTMLElement | undefined;
    
    switch (fieldName) {
      case 'name':
        element = nameInput.value;
        break;
      case 'phone':
        element = phoneInput.value;
        break;
      case 'email':
        element = emailInput.value;
        break;
      case 'agreement':
        element = agreementLabel.value;
        break;
    }
    
    if (element) {
      element.scrollIntoView({ 
        behavior: 'smooth', 
        block: 'center' 
      });
      
      if (fieldName !== 'agreement' && element instanceof HTMLInputElement) {
        setTimeout(() => {
          element.focus();
        }, 500);
      }
    }
  });
};

const filteredOffices = computed(() => {
  if (selectedCategory.value && selectedCategory.value.toLowerCase().includes('самовывоз')) {
    return offices.value;
  }
  
  if (selectedMode.value?.handler === 'pickup') {
    return offices.value;
  }
  
  return [];
});

const shouldShowDeliveryAddress = computed(() => {
  return selectedCategory.value && selectedCategory.value.toLowerCase().includes('доставка');
});

const shouldShowOffices = computed(() => {
  return selectedCategory.value && selectedCategory.value.toLowerCase().includes('самовывоз');
});

const getItemImage = (item: any): string => {
  if (item.image) {
    if (item.image.startsWith('http')) {
      return item.image;
    } else {
      const cleanPath = item.image.startsWith('/') ? item.image.slice(1) : item.image;
      return `${API_CONFIG.BASE_URL}/${cleanPath}`;
    }
  }
  
  return '/images/product-2.png';
};

const incrementQuantity = async (item: ICartItem, event?: Event) => {
  if (event) {
    event.preventDefault();
    event.stopPropagation();
  }
  
  try {
    console.log('Incrementing quantity for item:', item.cart_id);
    const newQuantity = item.count + 1;
    const success = await updateCartItemQuantity(item, newQuantity);
    if (!success) {
      console.error('Failed to increment quantity');
    } else {
      console.log('Successfully incremented quantity');
    }
  } catch (error) {
    console.error('Error incrementing quantity:', error);
  }
};

const decrementQuantity = async (item: ICartItem, event?: Event) => {
  if (event) {
    event.preventDefault();
    event.stopPropagation();
  }
  
  try {
    if (item.count <= 1) return;
    console.log('Decrementing quantity for item:', item.cart_id);
    const newQuantity = item.count - 1;
    const success = await updateCartItemQuantity(item, newQuantity);
    if (!success) {
      console.error('Failed to decrement quantity');
    } else {
      console.log('Successfully decremented quantity');
    }
  } catch (error) {
    console.error('Error decrementing quantity:', error);
  }
};


const removeItem = async (item: any): Promise<void> => {
  itemsLoading.value.add(item.cart_id);
  try {
    const success = await removeCartItem(item);
    if (!success) {
      console.error('Failed to remove item');
    }
    await cartStore.fetchCartInfo(false);
  } catch (error) {
    console.error('Error removing item:', error);
  } finally {
    itemsLoading.value.delete(item.cart_id);
  }
};

const handleCategorySelect = async (category: string) => {
  selectedCategory.value = category;
  
  const selectedModeData = availableModes.value.find(mode => mode.name === category);
  console.log('Found mode data:', selectedModeData);
  
  if (selectedModeData) {
    selectMode(selectedModeData.id);
  }
};

const handleOfficeSelect = async (officeId: number) => {
  selectOffice(officeId);
  
  if (selectedMode.value) {
    try {
      // Подтверждаем выбор способа доставки
      await confirmSelection(undefined, selectedSdekPoint.value ? {
        sdek_point_id: selectedSdekPoint.value.point_id,
        sdek_point_name: selectedSdekPoint.value.point_name,
        sdek_city: selectedSdekPoint.value.city,
        sdek_address: selectedSdekPoint.value.address,
        sdek_work_time: selectedSdekPoint.value.work_time,
        sdek_phone: selectedSdekPoint.value.phone
      } : undefined);
    } catch (error) {
      console.error('Error confirming selection:', error);
    }
  } else {
    console.error('No selectedMode available!');
  }
};

let deliveryAddressTimeout: number | null = null;

const handleDeliveryAddressChange = () => {
  if (deliveryAddressTimeout) {
    clearTimeout(deliveryAddressTimeout);
  }
  
  deliveryAddressTimeout = setTimeout(async () => {
    if (selectedMode.value && !isPickupMode.value && deliveryAddress.value.trim()) {
      try {
        console.log('Confirming delivery address:', deliveryAddress.value);
        await confirmSelection(deliveryAddress.value, selectedSdekPoint.value ? {
          sdek_point_id: selectedSdekPoint.value.point_id,
          sdek_point_name: selectedSdekPoint.value.point_name,
          sdek_city: selectedSdekPoint.value.city,
          sdek_address: selectedSdekPoint.value.address,
          sdek_work_time: selectedSdekPoint.value.work_time,
          sdek_phone: selectedSdekPoint.value.phone
        } : undefined);
      } catch (error) {
        console.error('Error confirming delivery:', error);
      }
    }
  }, 1000);
};

const mapCoordinates = computed(() => {
  if (selectedOffice.value?.coordinates) {
    const { latitude, longitude } = selectedOffice.value.coordinates;
    return `${longitude},${latitude}`;
  }
  
  return '38.938057,47.213819';
});

const mapUrl = computed(() => {
  return `https://yandex.ru/map-widget/v1/?ll=${mapCoordinates.value}&z=15.57`;
});


const paymentMethodName = computed(() => {
  return selectedPaymentMethod.value === 'card' ? 'Картой онлайн' : selectedPaymentMethod.value === 'sbp' ? 'СБП-онлайн' : 'Т-Банк';
});

const handlePaymentMethodSelect = (method: 'card' | 'sbp' | 'tbank') => {
  selectedPaymentMethod.value = method;
};

const closeConfirmModal = () => {
  showConfirmModal.value = false;
  clearCheckoutSummary();
};

const closeTbankModal = () => {
  showTbankModal.value = false;
  tbankOrderData.value = null;
};

const onTbankPaymentSuccess = async (orderId: number) => {
  console.log('✅ T-Bank payment successful for order:', orderId);
  
  showTbankModal.value = false;
  tbankOrderData.value = null;
  
  // Очищаем форму
  customerName.value = '';
  customerEmail.value = '';
  customerComment.value = '';
  
  // Обновляем корзину
  await fetchCartInfo(false);
  
  // Показываем уведомление об успешной оплате
  alert(`✅ Заказ №${orderId} успешно оплачен!\n\nСпасибо за покупку! Наш менеджер свяжется с вами в ближайшее время.`);
};

const confirmOrder = async () => {
  console.log('Creating order...');
  
  const orderResponse = await createOrderFromCart(
    getCleanPhone(),
    customerEmail.value,
    customerComment.value,
    agreementAccepted.value
  );
  
  if (orderResponse && orderResponse.success) {
    console.log('Order created successfully:', orderResponse);
    
    showConfirmModal.value = false;
    clearCheckoutSummary();
    
    alert(`Заказ успешно создан! Номер заказа: ${orderResponse.order_id}\nСумма: ${orderResponse.order_total_formatted}\nВремя создания: ${orderResponse.created_time_formatted}`);
    
    customerName.value = '';
    customerEmail.value = '';
    customerComment.value = '';
    
    await fetchCartInfo(false);
  } else {
    console.error('Failed to create order');
  }
};

const handleCheckout = async () => {
  clearCheckoutError();
  fieldErrors.value = {
    name: false,
    phone: false,
    email: false,
    agreement: false
  };
  
  // Если выбран Т-Банк, открываем модальное окно оплаты
  if (selectedPaymentMethod.value === 'tbank') {
    console.log('🏦 Opening T-Bank payment modal...');
    
    // Валидируем обязательные поля для Т-Банк
    let tbankErrors = false;
    let firstTbankErrorField = '';
    
    if (!customerName.value.trim()) {
      fieldErrors.value.name = true;
      tbankErrors = true;
      if (!firstTbankErrorField) firstTbankErrorField = 'name';
    }
    
    const phoneValid = isValidPhone();
    const cleanPhone = getCleanPhone();
    
    if (!phoneValid || !cleanPhone || cleanPhone.length < 10) {
      fieldErrors.value.phone = true;
      tbankErrors = true;
      if (!firstTbankErrorField) firstTbankErrorField = 'phone';
    }
    
    if (!agreementAccepted.value) {
      fieldErrors.value.agreement = true;
      tbankErrors = true;
      if (!firstTbankErrorField) firstTbankErrorField = 'agreement';
    }
    
    // Проверяем наличие товаров в корзине
    if (!cartStore.cartItems || cartStore.cartItems.length === 0) {
      checkoutError.value = 'Корзина пуста';
      return;
    }
    
    // Если есть ошибки валидации, прокручиваем к первому полю с ошибкой
    if (tbankErrors) {
      console.log('❌ T-Bank validation failed, scrolling to:', firstTbankErrorField);
      scrollToErrorField(firstTbankErrorField);
      return;
    }
    
    try {
      // Получаем правильный токен сессии (авторизованный или гостевой)
      const getSessionToken = async (): Promise<string | null> => {
        const AUTH_TOKEN_KEY = 'auth_token';
        const AUTH_EXPIRES_KEY = 'auth_expires';
        const AUTH_STATUS_KEY = 'auth_status';
        
        const isTokenValid = (): boolean => {
          const token = localStorage.getItem(AUTH_TOKEN_KEY);
          const expires = localStorage.getItem(AUTH_EXPIRES_KEY);
          const authStatus = localStorage.getItem(AUTH_STATUS_KEY);
          
          if (!token || !expires || authStatus !== 'authorized') {
            return false;
          }
          
          const expirationTime = parseInt(expires, 10);
          const currentTime = Math.floor(Date.now() / 1000);
          
          return currentTime < expirationTime;
        };

        if (isTokenValid()) {
          return localStorage.getItem(AUTH_TOKEN_KEY);
        } else {
          const { useGuestSession } = await import('@/shared/composables/useGuestSession');
          const { ensureValidSession } = useGuestSession();
          const session = await ensureValidSession();
          return session?.session_token || null;
        }
      };
      
      const sessionToken = await getSessionToken();
      if (!sessionToken) {
        checkoutError.value = 'Не удалось получить токен сессии для оплаты';
        return;
      }
      
      // Рассчитываем общую сумму
      const totalAmount = cartStore.cartItems.reduce((sum: number, item: any) => sum + (item.price * item.count), 0);
      
      // Определяем способ доставки
      let deliveryMethod: 'pickup' | 'delivery' | 'sdek' = 'pickup';
      if (selectedMode.value?.handler === 'delivery') {
        deliveryMethod = 'delivery';
      } else if (selectedMode.value?.handler === 'sdek') {
        deliveryMethod = 'sdek';
      }
      
      // Логируем товары корзины перед передачей
      console.log('🛒 [CART] Товары в корзине cartItems:', cartItems);
      console.log('🛒 [CART] Количество товаров:', cartItems?.length || 0);
      console.log('🛒 [CART] Общая сумма:', totalAmount);
      
      // Подготавливаем данные для модального окна
      tbankOrderData.value = {
        customer_name: customerName.value.trim(),
        customer_phone: cleanPhone,
        customer_email: customerEmail.value.trim() || undefined,
        order_comment: customerComment.value.trim() || undefined,
        delivery_method: deliveryMethod,
        delivery_address: deliveryAddress.value || undefined,
        sdek_point_id: selectedSdekPoint.value?.point_id || undefined,
        total_amount: totalAmount,
        session_token: sessionToken,
        cart_items: cartItems // Передаем товары корзины для неавторизованных пользователей (cartItems уже массив из store)
      };
      
      console.log('📤 [CART] Данные для T-Bank модали:', tbankOrderData.value);
      
      // Открываем модальное окно оплаты
      showTbankModal.value = true;
      
    } catch (error) {
      console.error('❌ T-Bank preparation error:', error);
      const errorMessage = error instanceof Error ? error.message : 'Неизвестная ошибка';
      checkoutError.value = `Ошибка подготовки платежа: ${errorMessage}`;
      return;
    }
  }
  
  // Стандартная валидация для других способов оплаты
  let hasErrors = false;
  let firstErrorField = '';
  
  if (!customerName.value.trim()) {
    fieldErrors.value.name = true;
    hasErrors = true;
    if (!firstErrorField) firstErrorField = 'name';
  }
  
  const phoneValid = isValidPhone();
  console.log('Phone validation in Cart:', {
    formattedPhone: formattedPhone.value,
    cleanPhone: getCleanPhone(),
    isValid: phoneValid
  });
  
  if (!phoneValid) {
    fieldErrors.value.phone = true;
    hasErrors = true;
    if (!firstErrorField) firstErrorField = 'phone';
  }
  
  if (!agreementAccepted.value) {
    fieldErrors.value.agreement = true;
    hasErrors = true;
    if (!firstErrorField) firstErrorField = 'agreement';
  }
  
  if (hasErrors) {
    scrollToErrorField(firstErrorField);
    return;
  }
  
  try {
    console.log('Starting checkout validation...');
    console.log('Customer data:', {
      name: customerName.value,
      phone: getCleanPhone(),
      email: customerEmail.value,
      agreement: agreementAccepted.value
    });
    
    // Для других способов оплаты используем стандартную валидацию
    const result = await validateCheckoutData(
      getCleanPhone(),
      customerEmail.value,
      agreementAccepted.value
    );
    
    if (result && result.is_valid) {
      console.log('Validation successful, showing confirmation modal...');
      
      const summaryResult = await getCheckoutSummaryData();
      if (summaryResult && summaryResult.success) {
        showConfirmModal.value = true;
      } else {
        console.error('Failed to get checkout summary');
      }
    } else {
      console.log('Validation failed:', result);
      let firstServerErrorField = '';
      
      if (result && result.validation_details) {
        if (!result.validation_details.contacts_valid) {
          fieldErrors.value.phone = true;
          fieldErrors.value.email = true;
          if (!firstServerErrorField) firstServerErrorField = 'phone';
        }
        if (!result.validation_details.users_agreement_accepted) {
          fieldErrors.value.agreement = true;
          if (!firstServerErrorField) firstServerErrorField = 'agreement';
        }
        
        if (firstServerErrorField) {
          scrollToErrorField(firstServerErrorField);
        }
      }
    }
  } catch (error) {
    console.error('Checkout error:', error);
  }
};

const fillUserData = () => {
  if (isAuthorized.value && userProfile.value) {
    const fullName = [
      userProfile.value.name,
      userProfile.value.surname,
      userProfile.value.patronymic
    ].filter(Boolean).join(' ');
    
    if (fullName && !customerName.value) {
      customerName.value = fullName;
    }
    
    if (userProfile.value.email && !customerEmail.value) {
      customerEmail.value = userProfile.value.email;
    }
    
    if (userProfile.value.phone && !formattedPhone.value) {
      phone.value = userProfile.value.phone;
    }
  }
};

watch([isAuthorized, userProfile], () => {
  fillUserData();
}, { immediate: true });

</script>

<!-- Стили для sticky поведения теперь в Cart.vue -->

<!-- Все стили для sticky поведения теперь в Cart.vue -->