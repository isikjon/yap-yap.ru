<template>
    <div v-if="showSuccessMessage" 
         class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            {{ successMessage }}
        </div>
    </div>

    <div v-if="cartError" 
         class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ cartError }}
            </div>
            <button @click="clearError" class="ml-4 text-white hover:text-gray-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="x-ident">
        <div class="p-[17px_0_0] lg:p[17px_37px_0] lg:ml-[395px] ">
            <div class="flex flex-wrap justify-between md:justify-start">
                <div v-for="sticker in productStickers" :key="sticker.id"
                    class="moon-bg-dark flex items-center text-[10px] md:text-[14px] p-[5px_15px] rounded-[16px] mr-[15px] mb-[5px]"
                    :style="{ 
                        backgroundColor: sticker.color_background || '#F5F5F5', 
                        color: sticker.color_text || '#000' 
                    }">
                    {{ sticker.value }}
                </div>
                <div v-if="productStickers.length === 0"
                    class="moon-bg-dark flex items-center bg-[#F5F5F5] text-[10px] md:text-[14px] p-[5px_15px] rounded-[16px] mr-[15px]">
                    Оптимальный выбор</div>
                <div class="flex">
                    <button v-if="!isProductFavorite" @click="toggleFav" :disabled="favoritesLoading"
                        class="fav text-[0] flex items-center border border-[#0A49BC] hover:bg-[#0A49BC] hover:text-[#fff] p-[5px] md:p-[5px_15px] ml-[10px] md:mr-[15px] rounded-[6px] md:rounded-[16px] text-[#0A49BC] md:text-[14px] disabled:opacity-50">
                        <svg width="24" height="21" viewBox="0 0 24 21" class="md:mr-[10px]" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.13488 1C3.74675 1 1 3.74675 1 7.13488C1 13.2698 8.25031 18.8469 12.1543 20.1442C16.0583 18.8469 23.3087 13.2698 23.3087 7.13488C23.3087 3.74675 20.5619 1 17.1738 1C15.0991 1 13.2642 2.0301 12.1543 3.60677C11.5886 2.80098 10.8371 2.14337 9.96336 1.68961C9.08962 1.23585 8.11941 0.999305 7.13488 1Z"
                                stroke="#0A49BC" stroke-width="0.724796" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Добавить в избранное</button>
                    <button v-if="isProductFavorite" @click="toggleFav" :disabled="favoritesLoading"
                        class="text-[0] flex items-center border border-[#0A49BC] bg-[#0A49BC] p-[5px] md:p-[5px_15px] ml-[10px] md:mr-[15px] rounded-[6px] md:rounded-[16px] text-[#fff] text-0 md:text-[14px] disabled:opacity-50">
                        <svg width="24" height="21" class="md:mr-[10px]" viewBox="0 0 24 21" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.13488 1C3.74675 1 1 3.74675 1 7.13488C1 13.2698 8.25031 18.8469 12.1543 20.1442C16.0583 18.8469 23.3087 13.2698 23.3087 7.13488C23.3087 3.74675 20.5619 1 17.1738 1C15.0991 1 13.2642 2.0301 12.1543 3.60677C11.5886 2.80098 10.8371 2.14337 9.96336 1.68961C9.08962 1.23585 8.11941 0.999305 7.13488 1Z"
                                fill="white" stroke="#0A49BC" stroke-width="0.724796" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        В избранном</button>
                    <button
                        class="fav border border-[#0A49BC] hover:bg-[#0A49BC] order-[-1] md:order-[1] rounded-[6px] w-[35px] md:w-[40px] items-center flex justify-center"
                        @click="toggleMes" :class="{ 'bg-[#0A49BC]': mes }">
                        <svg width="21" height="20" viewBox="0 0 21 20" class="inline-block" fill="none"
                            :class="{ 'fill-[#fff]': mes, 'fill-[#0A49BC]': !mes }" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M16.0898 13.4375C15.6351 13.4376 15.1865 13.5423 14.7787 13.7434C14.3708 13.9446 14.0148 14.2369 13.738 14.5977L7.33472 10.9635C7.54988 10.3392 7.54988 9.66086 7.33472 9.03659L13.738 5.40237C14.1849 5.98226 14.8306 6.37637 15.5506 6.50885C16.2707 6.64134 17.0143 6.50284 17.6384 6.12002C18.2625 5.73719 18.7229 5.13708 18.9312 4.43516C19.1394 3.73325 19.0807 2.97912 18.7663 2.31789C18.452 1.65667 17.9042 1.13506 17.2283 0.853448C16.5525 0.571835 15.7964 0.550111 15.1055 0.792457C14.4146 1.0348 13.8378 1.52409 13.486 2.16618C13.1342 2.80827 13.0323 3.55778 13.1998 4.27049L6.6875 7.96666C6.27998 7.53315 5.75161 7.23209 5.17091 7.10252C4.59021 6.97295 3.98398 7.02086 3.43084 7.24003C2.87769 7.4592 2.40317 7.83952 2.0688 8.33165C1.73444 8.82379 1.55566 9.40504 1.55566 10C1.55566 10.595 1.73444 11.1763 2.0688 11.6684C2.40317 12.1605 2.87769 12.5408 3.43084 12.76C3.98398 12.9792 4.59021 13.0271 5.17091 12.8975C5.75161 12.768 6.27998 12.4669 6.6875 12.0334L13.1999 15.7296C13.0595 16.3296 13.1093 16.9584 13.3424 17.5288C13.5755 18.0992 13.9803 18.5829 14.5007 18.9129C15.0211 19.2428 15.6313 19.4027 16.2467 19.3702C16.862 19.3377 17.452 19.1145 17.9348 18.7316C18.4176 18.3487 18.7692 17.8251 18.941 17.2333C19.1127 16.6415 19.096 16.011 18.8933 15.4291C18.6905 14.8472 18.3117 14.3429 17.8093 13.986C17.307 13.6291 16.706 13.4374 16.0898 13.4375ZM16.0898 1.87502C16.4298 1.87502 16.7621 1.97583 17.0447 2.16469C17.3274 2.35354 17.5477 2.62198 17.6778 2.93604C17.8078 3.2501 17.8419 3.59568 17.7756 3.92909C17.7092 4.26249 17.5456 4.56874 17.3052 4.80911C17.0648 5.04949 16.7586 5.21318 16.4252 5.2795C16.0917 5.34582 15.7462 5.31178 15.4321 5.18169C15.118 5.0516 14.8496 4.83131 14.6608 4.54866C14.4719 4.26601 14.3711 3.93371 14.3711 3.59377C14.3716 3.13809 14.5528 2.70121 14.8751 2.37899C15.1973 2.05678 15.6342 1.87553 16.0898 1.87502ZM4.52734 11.7188C4.1874 11.7188 3.8551 11.618 3.57245 11.4291C3.28981 11.2403 3.06951 10.9718 2.93942 10.6578C2.80933 10.3437 2.7753 9.99812 2.84162 9.66471C2.90793 9.33131 3.07163 9.02505 3.312 8.78468C3.55237 8.54431 3.85862 8.38062 4.19203 8.3143C4.52543 8.24798 4.87102 8.28202 5.18508 8.41211C5.49914 8.54219 5.76757 8.76249 5.95643 9.04514C6.14529 9.32778 6.24609 9.66009 6.24609 10C6.24558 10.4557 6.06434 10.8926 5.74212 11.2148C5.4199 11.537 4.98303 11.7183 4.52734 11.7188ZM16.0898 18.125C15.7499 18.125 15.4176 18.0242 15.135 17.8354C14.8523 17.6465 14.632 17.3781 14.5019 17.064C14.3718 16.75 14.3378 16.4044 14.4041 16.071C14.4704 15.7376 14.6341 15.4313 14.8745 15.1909C15.1149 14.9506 15.4211 14.7869 15.7545 14.7205C16.0879 14.6542 16.4335 14.6883 16.7476 14.8184C17.0616 14.9484 17.3301 15.1687 17.5189 15.4514C17.7078 15.734 17.8086 16.0663 17.8086 16.4063C17.8081 16.862 17.6268 17.2988 17.3046 17.6211C16.9824 17.9433 16.5455 18.1245 16.0898 18.125Z" />
                        </svg></button>
                    <div v-if="mes">
                        <div
                            class="absolute z-20  left-[-1/2] transform-translate-x-1/2 md:transform-none md:left-auto  mt-[38px] ml-[-280px] md:ml-[-35px] bg-[rgba(255,255,255,0.7)] backdrop-blur-md p-[20px] rounded-[10px] shadow-[0_0_5px_0_rgba(0,0,0,0.25)]">
                            <div class="ya-share2" data-services="messenger,vkontakte,odnoklassniki,telegram,whatsapp,copy"></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row pt-[20px] w-full lg:pt-0">
            <div class="flex flex-col items-center w-full md:w-[370px]">
                <div class="w-full relative m-[0] md:m-[28px_0_35px]">
                    <button v-if="shouldShowThumbnails" @click="prevMainSlider"
                        class="absolute top-[32%] md:top-[47%] left-0 px-2 py-1 bg-gray-200 rounded-md">
                        <svg width="11" height="21" viewBox="0 0 11 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.79544 10.0058L10.2874 1.27877C10.3574 1.20844 10.4126 1.12494 10.4501 1.03311C10.4875 0.941279 10.5063 0.842935 10.5055 0.74377C10.5047 0.644604 10.4842 0.546587 10.4453 0.45539C10.4063 0.364193 10.3497 0.281627 10.2786 0.212469C10.2075 0.143312 10.1234 0.0889362 10.0312 0.0524894C9.93897 0.0160426 9.84042 -0.00175181 9.74127 0.000135901C9.64212 0.00202361 9.54433 0.023556 9.45356 0.0634869C9.36278 0.103418 9.28083 0.160954 9.21244 0.232767L0.21244 9.48277C0.0762178 9.62278 0 9.81042 0 10.0058C0 10.2011 0.0762178 10.3888 0.21244 10.5288L9.21244 19.7788C9.28083 19.8506 9.36278 19.9081 9.45356 19.948C9.54433 19.988 9.64212 20.0095 9.74127 20.0114C9.84042 20.0133 9.93897 19.9955 10.0312 19.959C10.1234 19.9226 10.2075 19.8682 10.2786 19.7991C10.3497 19.7299 10.4063 19.6473 10.4453 19.5561C10.4842 19.4649 10.5047 19.3669 10.5055 19.2678C10.5063 19.1686 10.4875 19.0703 10.4501 18.9784C10.4126 18.8866 10.3574 18.8031 10.2874 18.7328L1.79544 10.0058Z"
                                fill="#C9C9C9" />
                        </svg>
                    </button>
                    <img :src="dependentImage" alt="Image"
                        class="md:w-full mx-[auto] md:h-[157px] mb-[44px] md:mb-0 object-contain " />
                    
                    <button v-if="shouldShowThumbnails" @click="nextMainSlider"
                        class="absolute top-[32%] md:top-[47%] right-0 px-2 py-1 bg-gray-200  rounded-md">
                        <svg width="11" height="21" viewBox="0 0 11 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.71042 10.0058L0.21842 1.27877C0.148504 1.20844 0.0932302 1.12494 0.0557957 1.03311C0.0183611 0.941279 -0.000490189 0.842935 0.000333786 0.74377C0.00115776 0.644604 0.0216398 0.546587 0.0605946 0.45539C0.0995493 0.364193 0.156203 0.281627 0.227278 0.212469C0.298352 0.143312 0.382437 0.0889362 0.474665 0.0524894C0.566893 0.0160426 0.665435 -0.00175181 0.764585 0.000135901C0.863736 0.00202361 0.961528 0.023556 1.0523 0.0634869C1.14307 0.103418 1.22503 0.160954 1.29342 0.232767L10.2934 9.48277C10.4296 9.62278 10.5059 9.81042 10.5059 10.0058C10.5059 10.2011 10.4296 10.3888 10.2934 10.5288L1.29342 19.7788C1.22503 19.8506 1.14307 19.9081 1.0523 19.948C0.961528 19.988 0.863736 20.0095 0.764585 20.0114C0.665435 20.0133 0.566893 19.9955 0.474665 19.959C0.382437 19.9226 0.298352 19.8682 0.227278 19.7991C0.156203 19.7299 0.0995493 19.6473 0.0605946 19.5561C0.0216398 19.4649 0.00115776 19.3669 0.000333786 19.2678C-0.000490189 19.1686 0.0183611 19.0703 0.0557957 18.9784C0.0932302 18.8866 0.148504 18.8031 0.21842 18.7328L8.71042 10.0058Z"
                                fill="#777777" />
                        </svg></button>
                </div>
                <div class="w-full mb-8" v-if="shouldShowThumbnails">
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <button v-if="thumbnailImages.length > 3" @click="prevMainSlider" class="p-[0_5px_0_0]">
                                <svg width="6" height="12" viewBox="0 0 6 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1.02542 6L5.87543 0.766818C5.91536 0.724645 5.94693 0.674576 5.96831 0.619509C5.98969 0.564442 6.00046 0.505469 5.99999 0.446005C5.99952 0.38654 5.98782 0.327763 5.96557 0.273077C5.94332 0.21839 5.91096 0.168879 5.87037 0.127408C5.82978 0.0859375 5.78176 0.053331 5.72908 0.0314755C5.67641 0.00962003 5.62013 -0.00105048 5.5635 8.14938e-05C5.50687 0.00121347 5.45102 0.0141255 5.39918 0.0380702C5.34734 0.062015 5.30053 0.096517 5.26147 0.13958L0.12133 5.68638C0.04353 5.77034 0 5.88286 0 6C0 6.11714 0.04353 6.22966 0.12133 6.31362L5.26147 11.8604C5.30053 11.9035 5.34734 11.938 5.39918 11.9619C5.45102 11.9859 5.50687 11.9988 5.5635 11.9999C5.62013 12.0011 5.67641 11.9904 5.72908 11.9685C5.78176 11.9467 5.82978 11.9141 5.87037 11.8726C5.91096 11.8311 5.94332 11.7816 5.96557 11.7269C5.98782 11.6722 5.99952 11.6135 5.99999 11.554C6.00046 11.4945 5.98969 11.4356 5.96831 11.3805C5.94693 11.3254 5.91536 11.2754 5.87543 11.2332L1.02542 6Z"
                                        fill="#C9C9C9" />
                                </svg>
                            </button>
                            <div class="flex space-x-2 overflow-x-auto scrollbar-hide">
                                <img v-for="(image, thumbnailIndex) in thumbnailImages" :key="thumbnailIndex" :src="image"
                                    alt="Bulb Image"
                                    class="border border-[#F3F3F3] flex-shrink-0 w-[46px] h-[46px] md:w-[61px] md:h-[61px] rounded-md cursor-pointer object-cover hover:border-[#0A49BC]"
                                    @click="setMainSliderIndexFromThumbnail(thumbnailIndex)" />
                            </div>
                            <button v-if="thumbnailImages.length > 3" @click="nextMainSlider" class="px-2 py-1 bg-gray-200 hover:bg-gray-300 rounded-md">
                                <svg width="6" height="12" viewBox="0 0 6 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M4.97458 6L0.124569 0.766818C0.0846386 0.724645 0.0530701 0.674576 0.0316901 0.619509C0.0103106 0.564442 -0.000455856 0.505469 1.43051e-05 0.446005C0.000484943 0.38654 0.0121827 0.327763 0.034431 0.273077C0.0566792 0.21839 0.0890355 0.168879 0.129628 0.127408C0.170221 0.0859375 0.218244 0.053331 0.270917 0.0314755C0.323591 0.00962003 0.379871 -0.00105048 0.436499 8.14938e-05C0.493126 0.00121347 0.548978 0.0141255 0.600821 0.0380702C0.652665 0.062015 0.69947 0.096517 0.73853 0.13958L5.87867 5.68638C5.95647 5.77034 6 5.88286 6 6C6 6.11714 5.95647 6.22966 5.87867 6.31362L0.73853 11.8604C0.69947 11.9035 0.652665 11.938 0.600821 11.9619C0.548978 11.9859 0.493126 11.9988 0.436499 11.9999C0.379871 12.0011 0.323591 11.9904 0.270917 11.9685C0.218244 11.9467 0.170221 11.9141 0.129628 11.8726C0.0890355 11.8311 0.0566792 11.7816 0.034431 11.7269C0.0121827 11.6722 0.000484943 11.6135 1.43051e-05 11.554C-0.000455856 11.4945 0.0103106 11.4356 0.0316901 11.3805C0.0530701 11.3254 0.0846386 11.2754 0.124569 11.2332L4.97458 6Z"
                                        fill="#777777" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-0 md:p-[0_37px_17px] w-full flex flex-col">

                <h1 class="title text-[18px] order-1 md:text-[35px] mt-[18px]">{{ product.name }}</h1>
                <div class="text-[14px] order-2 md:text-[21px]">
                    {{ product.article ? product.article + (product.manufacturer ? " • " + product.manufacturer : "") : product.manufacturer }}
                </div>
                <div class="text-[#777] order-3 mt-[20px] mb-[20px] md:mb-0">Забрать завтра <span
                        class="text-[#0A49BC]">с 10:00 до 22:00</span>
                </div>
                <div
                    class="order-[-1] md:order-4 flex items-center text-[#777] text-[12px] md:text-[14px] md:mb-[35px] mt-[-15px] md:mt-[15px]"
                    v-if="currentPrice && currentPrice.exist > 0">
                    <svg width="17" height="13" viewBox="0 0 17 13" class="mr-[7px]" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z"
                            fill="#10E125" />
                    </svg>
                    Товар в наличии
                </div>
                <div
                    class="order-[-1] md:order-4 flex items-center text-[#777] text-[12px] md:text-[14px] md:mb-[35px] mt-[-15px] md:mt-[15px]"
                    v-else>
                    <svg width="17" height="13" viewBox="0 0 17 13" class="mr-[7px]" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12.5125 5.7L6.81255 0L5.38755 1.425L9.66255 5.7L0.487549 14.875L1.91255 16.3L12.5125 5.7Z"
                            fill="#E12510" />
                    </svg>
                    Товар под заказ
                </div>
                <div class="order-5 text-[25px] md:text-[35px]" v-if="currentPrice">
                    {{ currentPrice.price > 0 ? (currentPrice.price + ' ₽') : 'Цена по запросу' }}
                    <span v-if="currentPrice.price_crossed_out > 0" 
                          class="text-[16px] md:text-[22px] text-[#8F8F8F] line-through ml-[25px] relative top-[-3px]">
                        {{ currentPrice.price_crossed_out + ' ₽' }}
                    </span>
                </div>
                <div class="order-5 text-[25px] md:text-[35px] text-[#777]" v-else>
                    Цена по запросу
                </div>

                <div v-if="isUcatsProduct" class="order-6 mt-[10px] text-[14px] text-[#777]">
                    <div v-if="pricesLoading" class="flex items-center">
                        <BaseLoader size="small" />
                        <span class="ml-2">Загрузка цен...</span>
                    </div>
                    <div v-else-if="pricesError" class="text-red-500">
                        Ошибка загрузки цен: {{ pricesError }}
                    </div>
                    <div v-else-if="hasOffers && totalOffers">
                        Найдено {{ totalOffers }} {{ totalOffers === 1 ? 'предложение' : totalOffers < 5 ? 'предложения' : 'предложений' }}
                        <span v-if="bestPrice" class="text-[#0A49BC]">
                            • Лучшая цена: {{ bestPrice.price_formatted.replace(/<[^>]*>/g, '') }}
                        </span>
                    </div>
                    <div v-else-if="!hasOffers" class="text-[#777]">
                        Предложения не найдены
                    </div>
                </div>

                <!-- <button 
        class="mt-[38px] bg-[#fff] border border-[#0A49BC] flex justify-center text-[#0A49BC] rounded-[10px] text-[20px] uppercase font-[300] w-[254px] p-[20px_0]">
        Узнать цену</button>-->
                <!--<button 
        class="mt-[38px] bg-[#fff] border border-[#0A49BC] flex justify-center text-[#0A49BC] rounded-[10px] text-[20px] uppercase font-[300] w-[254px] p-[20px_0]">
          <svg width="30" height="29" class="mr-[15px]" viewBox="0 0 30 29" fill="none" xmlns="http://www.w3.org/2000/svg">
          <g clip-path="url(#clip0_50_64820)">
          <rect width="29" height="29" transform="translate(0.5)" fill="white"/>
          <path d="M1.21875 1.78418H3.79128C4.94049 1.78418 5.5151 1.78418 5.94771 2.09625C6.38032 2.40832 6.56195 2.95321 6.9252 4.04298L7.82344 6.7377" stroke="#0A49BC" stroke-linecap="round"/>
          <path d="M24.3346 23.2494H8.73106C8.49164 23.2494 8.3711 23.2494 8.27864 23.2395C8.04938 23.2139 7.82802 23.1406 7.62883 23.0242C7.42965 22.9079 7.25706 22.7511 7.12218 22.5639C6.9873 22.3768 6.89314 22.1634 6.84576 21.9377C6.79837 21.7119 6.79882 21.4787 6.84707 21.2531C6.88503 21.107 6.92966 20.9626 6.98082 20.8205C7.06668 20.5663 7.10796 20.4391 7.15584 20.3252C7.39088 19.7622 7.77729 19.2753 8.27218 18.9186C8.76708 18.5619 9.35112 18.3492 9.95953 18.3042C10.0817 18.2959 10.2155 18.2959 10.483 18.2959H19.3811" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M18.8518 18.296H13.8306C11.7171 18.296 10.6604 18.296 9.83477 17.7511C9.00753 17.2062 8.59143 16.2353 7.75924 14.2936L7.48019 13.643C6.14274 10.5223 5.47567 8.96522 6.20879 7.85068C6.94521 6.73779 8.64262 6.73779 12.0341 6.73779H20.7523C24.55 6.73779 26.4472 6.73779 27.1638 7.97122C27.8788 9.20464 26.9376 10.8525 25.0536 14.1483L24.5863 14.9689C23.6584 16.592 23.1944 17.4044 22.425 17.8502C21.6555 18.296 20.7209 18.296 18.8518 18.296Z" stroke="#0A49BC" stroke-linecap="round"/>
          <path d="M23.5107 26.2261C24.1464 26.2262 24.6621 26.7417 24.6621 27.3774C24.662 28.0131 24.1464 28.5287 23.5107 28.5288C22.875 28.5288 22.3595 28.0131 22.3594 27.3774C22.3594 26.7417 22.875 26.2261 23.5107 26.2261Z" fill="white" stroke="#0A49BC"/>
          <path d="M10.2998 26.2261C10.9355 26.2262 11.4512 26.7417 11.4512 27.3774C11.4511 28.0131 10.9354 28.5287 10.2998 28.5288C9.66409 28.5288 9.14854 28.0131 9.14844 27.3774C9.14844 26.7417 9.66403 26.2261 10.2998 26.2261Z" fill="white" stroke="#0A49BC"/>
          </g>
          <defs>
          <clipPath id="clip0_50_64820">
          <rect width="29" height="29" fill="white" transform="translate(0.5)"/>
          </clipPath>
          </defs>
          </svg>Заказать</button>-->

                <button v-if="!addToCart && canAddToCart" @click="addCart"
                    class="order-7 mt-[15px] md:mt-[38px] bg-[#0A49BC] hover:bg-[#083FA4] flex justify-center text-[#fff] rounded-[10px] text-[14px] leading-[28px] md:text-[20px] uppercase font-[300] w-full md:w-[254px] p-[12px_0] md:p-[20px_0]">
                    <svg width="28" height="28" viewBox="0 0 28 28" class="mr-[15px]" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0.71875 0.78418H3.29128C4.44049 0.78418 5.0151 0.78418 5.44771 1.09625C5.88032 1.40832 6.06195 1.95321 6.4252 3.04298L7.32344 5.7377"
                            stroke="white" stroke-linecap="round" />
                        <path
                            d="M23.8346 22.2494H8.23106C7.99164 22.2494 7.8711 22.2494 7.77864 22.2395C7.54938 22.2139 7.32802 22.1406 7.12883 22.0242C6.92965 21.9079 6.75706 21.7511 6.62218 21.5639C6.4873 21.3768 6.39314 21.1634 6.34576 20.9377C6.29837 20.7119 6.29882 20.4787 6.34707 20.2531C6.38503 20.107 6.42966 19.9626 6.48082 19.8205C6.56668 19.5663 6.60796 19.4391 6.65584 19.3252C6.89088 18.7622 7.27729 18.2753 7.77218 17.9186C8.26708 17.5619 8.85112 17.3492 9.45953 17.3042C9.58172 17.2959 9.71546 17.2959 9.98295 17.2959H18.8811"
                            stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M18.3518 17.296H13.3306C11.2171 17.296 10.1604 17.296 9.33477 16.7511C8.50753 16.2062 8.09143 15.2353 7.25924 13.2936L6.98019 12.643C5.64274 9.52228 4.97567 7.96522 5.70879 6.85068C6.44521 5.73779 8.14262 5.73779 11.5341 5.73779H20.2523C24.05 5.73779 25.9472 5.73779 26.6638 6.97122C27.3788 8.20464 26.4376 9.85252 24.5536 13.1483L24.0863 13.9689C23.1584 15.592 22.6944 16.4044 21.925 16.8502C21.1555 17.296 20.2209 17.296 18.3518 17.296Z"
                            stroke="white" stroke-linecap="round" />
                        <path
                            d="M23.0105 28.0284C23.9225 28.0284 24.6617 27.2892 24.6617 26.3772C24.6617 25.4653 23.9225 24.7261 23.0105 24.7261C22.0986 24.7261 21.3594 25.4653 21.3594 26.3772C21.3594 27.2892 22.0986 28.0284 23.0105 28.0284Z"
                            fill="white" />
                        <path
                            d="M9.79961 28.0284C10.7115 28.0284 11.4508 27.2892 11.4508 26.3772C11.4508 25.4653 10.7115 24.7261 9.79961 24.7261C8.88769 24.7261 8.14844 25.4653 8.14844 26.3772C8.14844 27.2892 8.88769 28.0284 9.79961 28.0284Z"
                            fill="white" />
                    </svg>
                    в корзину</button>
                
                <button v-if="!addToCart && canAddToCart" @click="handleAddToCart" :disabled="cartLoading"
                    class="order-8 mt-[10px] bg-white border-2 border-[#0A49BC] hover:bg-[#f8f9ff] disabled:opacity-50 disabled:cursor-not-allowed flex justify-center text-[#0A49BC] rounded-[10px] text-[12px] leading-[24px] md:text-[14px] uppercase font-[300] w-full md:w-[254px] p-[8px_0] md:p-[10px_0]">
                    <BaseLoader v-if="cartLoading" size="small" />
                    <span v-else>Быстро в корзину</span>
                </button>
                
                <div v-if="addToCart && canAddToCart" class="order-7 md:mt-[38px]">

                    <div class="flex items-center flex-wrap m-[10px_0]">
                        <button @click="decrement"
                            class="w-8 h-8 my-[10px] rounded-md border border-gray-300 text-xl font-bold flex items-center justify-center hover:bg-gray-100">-</button>
                        <span class="mx-2 my-[10px] text-lg">{{ count }}</span>
                        <button @click="increment"
                            class="w-8 h-8 my-[10px] mr-[15px] rounded-md border border-gray-300 text-xl font-bold flex items-center justify-center hover:bg-gray-100">+</button>

                        <button @click="handleCheckout" :disabled="cartLoading"
                            class="bg-[#0A49BC] hover:bg-[#083FA4] disabled:opacity-50 disabled:cursor-not-allowed flex justify-center text-[#fff] rounded-[10px] text-[20px] uppercase font-[300] md:w-[254px] w-full p-[12px_0] md:p-[20px_0]">
                            <BaseLoader v-if="cartLoading" size="small" image-class="w-5 h-5 mr-2" />
                            <svg v-else width="28" height="28" viewBox="0 0 28 28" class="mr-[15px]" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.71875 0.78418H3.29128C4.44049 0.78418 5.0151 0.78418 5.44771 1.09625C5.88032 1.40832 6.06195 1.95321 6.4252 3.04298L7.32344 5.7377"
                                    stroke="white" stroke-linecap="round" />
                                <path
                                    d="M23.8346 22.2494H8.23106C7.99164 22.2494 7.8711 22.2494 7.77864 22.2395C7.54938 22.2139 7.32802 22.1406 7.12883 22.0242C6.92965 21.9079 6.75706 21.7511 6.62218 21.5639C6.4873 21.3768 6.39314 21.1634 6.34576 20.9377C6.29837 20.7119 6.29882 20.4787 6.34707 20.2531C6.38503 20.107 6.42966 19.9626 6.48082 19.8205C6.56668 19.5663 6.60796 19.4391 6.65584 19.3252C6.89088 18.7622 7.27729 18.2753 7.77218 17.9186C8.26708 17.5619 8.85112 17.3492 9.45953 17.3042C9.58172 17.2959 9.71546 17.2959 9.98295 17.2959H18.8811"
                                    stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M18.3518 17.296H13.3306C11.2171 17.296 10.1604 17.296 9.33477 16.7511C8.50753 16.2062 8.09143 15.2353 7.25924 13.2936L6.98019 12.643C5.64274 9.52228 4.97567 7.96522 5.70879 6.85068C6.44521 5.73779 8.14262 5.73779 11.5341 5.73779H20.2523C24.05 5.73779 25.9472 5.73779 26.6638 6.97122C27.3788 8.20464 26.4376 9.85252 24.5536 13.1483L24.0863 13.9689C23.1584 15.592 22.6944 16.4044 21.925 16.8502C21.1555 17.296 20.2209 17.296 18.3518 17.296Z"
                                    stroke="white" stroke-linecap="round" />
                                <path
                                    d="M23.0105 28.0284C23.9225 28.0284 24.6617 27.2892 24.6617 26.3772C24.6617 25.4653 23.9225 24.7261 23.0105 24.7261C22.0986 24.7261 21.3594 25.4653 21.3594 26.3772C21.3594 27.2892 22.0986 28.0284 23.0105 28.0284Z"
                                    fill="white" />
                                <path
                                    d="M9.79961 28.0284C10.7115 28.0284 11.4508 27.2892 11.4508 26.3772C11.4508 25.4653 10.7115 24.7261 9.79961 24.7261C8.88769 24.7261 8.14844 25.4653 8.14844 26.3772C8.14844 27.2892 8.88769 28.0284 9.79961 28.0284Z"
                                    fill="white" />
                            </svg>
                            {{ cartLoading ? 'Оформление...' : 'оформить заказ' }}</button>

                    </div>
                </div>
                
                <!-- Альтернативные кнопки для товаров которые нельзя добавить в корзину -->
                <div v-if="!canAddToCart" class="order-7 mt-[15px] md:mt-[38px]">
                    <button v-if="!currentPrice || currentPrice.price === 0"
                        @click="openPriceRequestModal(props.product)"
                        class="w-full md:w-[254px] bg-[#0A49BC] hover:bg-[#083FA4] text-white rounded-[10px] text-[14px] leading-[28px] md:text-[20px] uppercase font-[300] p-[12px_0] md:p-[20px_0] flex items-center justify-center transition-colors duration-200">
                        <svg width="28" height="28" viewBox="0 0 24 24" class="mr-[15px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Узнать цену
                    </button>
                    <button v-else-if="currentPrice && currentPrice.exist <= 0"
                        class="w-full md:w-[254px] bg-[#0A49BC] hover:bg-[#083FA4] text-white rounded-[10px] text-[14px] leading-[28px] md:text-[20px] uppercase font-[300] p-[12px_0] md:p-[20px_0] flex items-center justify-center transition-colors duration-200">
                        <svg width="28" height="28" viewBox="0 0 24 24" class="mr-[15px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 17h5l-5 5v-5zM4 19h10v-1c0-2.757 2.243-5 5-5h1V5c0-1.103-.897-2-2-2H4c-1.103 0-2 .897-2 2v12c0 1.103.897 2 2 2z" fill="white"/>
                            <path d="M15 12h2v2h-2zM11 12h2v2h-2zM7 12h2v2h-2zM15 8h2v2h-2zM11 8h2v2h-2zM7 8h2v2h-2z" fill="#0A49BC"/>
                        </svg>
                        Уведомить о поступлении
                    </button>
                </div>

                <div class="order-9 text-[14px] md:text-[21px] mt-[15px] md:mt-[40px] font-bold mb-[13px]">
                    Условия доставки</div>
                <div
                    class="w-full text-[14px] md:text-[16px] order-10 flex justify-between md:w-[87%] p-[10px_0] border-[bottom] [border-bottom:1px_solid_#00000036]">
                    <span>Доставка СДЭК</span> <span>Сегодня</span>
                </div>
                <div
                    class="w-full text-[14px] md:text-[16px] order-11 flex justify-between md:w-[87%] p-[10px_0] border-[bottom] [border-bottom:1px_solid_#00000036]">
                    <span>Самовывоз из магазина</span> <span>От 3 дней</span>
                </div>


            </div>
        </div>

    </div>
    <div>
        <div class="x-ident mt-[15px]" >
            <div class="w-[calc(100vw-30px)] lg:w-full mt-[60px] md:mt-0 overflow-auto custom-scroll relative">
                <ul class="flex gap-3 mb-[15px] ">
                    <li class="text-[12px] md:text-[16px] whitespace-nowrap p-[10px_27px] md:p-[10px_30px] rounded-[20px] md:mr-[10px]"
                        @click="har = 1"
                        :class="{ 'bg-[#0A49BC] text-[#fff]': har == 1, 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-[#fff]': har != 1 }">
                        <button>Совместимые варианты ({{ relatedProducts.length }})</button>
                    </li>
                    <!-- <li v-if="isUcatsProduct && hasOffers" class="text-[12px] md:text-[16px] whitespace-nowrap p-[10px_27px] md:p-[10px_30px] rounded-[20px] md:mr-[10px]"
                        @click="har = 5"
                        :class="{ 'bg-[#0A49BC] text-[#fff]': har == 5, 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-[#fff]': har != 5 }">
                        <button>Предложения цен ({{ totalOffers }})</button>
                    </li> -->
                    <li class="text-[12px] md:text-[16px] p-[10px_20px] md:p-[10px_30px] rounded-[20px] md:mr-[10px]"
                        @click="har = 2"
                        :class="{ 'bg-[#0A49BC] text-[#fff]': har == 2, 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-[#fff]': har != 2 }">
                        <button>Характеристики</button>
                    </li>
                    <li class="text-[12px] md:text-[16px] p-[10px_20px] md:p-[10px_30px] rounded-[20px] md:mr-[10px]"
                        @click="har = 3"
                        :class="{ 'bg-[#0A49BC] text-[#fff]': har == 3, 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-[#fff]': har != 3 }">
                        <button>Применимость</button>
                    </li>
                    <li class="text-[12px] md:text-[16px] p-[10px_20px] md:p-[10px_30px] rounded-[20px] md:mr-[10px]"
                        @click="har = 4"
                        :class="{ 'bg-[#0A49BC] text-[#fff]': har == 4, 'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-[#fff]': har != 4 }">
                        <button>Описание</button>
                    </li>
                </ul>
            </div>
            <div v-if="har == 1"
                class="flex text-[#0A49BC] text-[16px] uppercase items-center font-bold mt-[15px] md:mt-[35px] pb-[10px] border-b border-b-[#C9C9C9]">
                оригинал
                <svg width="18" height="19" class="ml-[7px]" viewBox="0 0 18 19" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M9.752 7.896V16H8.328V7.896H9.752ZM10.072 5.352C10.072 5.49067 10.0427 5.62133 9.984 5.744C9.93067 5.86133 9.856 5.968 9.76 6.064C9.66933 6.15467 9.56267 6.22667 9.44 6.28C9.31733 6.33333 9.18667 6.36 9.048 6.36C8.90933 6.36 8.77867 6.33333 8.656 6.28C8.53867 6.22667 8.432 6.15467 8.336 6.064C8.24533 5.968 8.17333 5.86133 8.12 5.744C8.06667 5.62133 8.04 5.49067 8.04 5.352C8.04 5.21333 8.06667 5.08267 8.12 4.96C8.17333 4.832 8.24533 4.72267 8.336 4.632C8.432 4.536 8.53867 4.46133 8.656 4.408C8.77867 4.35467 8.90933 4.328 9.048 4.328C9.18667 4.328 9.31733 4.35467 9.44 4.408C9.56267 4.46133 9.66933 4.536 9.76 4.632C9.856 4.72267 9.93067 4.832 9.984 4.96C10.0427 5.08267 10.072 5.21333 10.072 5.352Z"
                        fill="#C9C9C9" />
                    <circle cx="9" cy="10" r="8.5" stroke="#C9C9C9" />
                </svg>
            </div>
        </div>

        <div class="x-ident pt-[25px] md:pt-[35px]" v-if="har == 1">
            <div class="hidden md:block">
                <div v-for="relatedProduct in visibleRelatedProducts" :key="relatedProduct.id" 
                     class="flex border-b border-b-[#e4e4e4] justify-between md:pb-[35px] md:mb-[35px] relative">
                    <img :src="relatedProduct.image || '/images/product-2.png'"
                        class="w-fit h-[65px] md:w-fit md:h-[173px] rounded-[15px] mr-[13px] md:mr-[24px]" />
                    <div class="w-[60%] md:w-[31%] mb-[50px]">
                        <button
                            class="whitespace-nowrap text-[#0A49BC] border border-[#0A49BC] rounded-[17px] mb-[25px] p-[6px_15px] text-[14px]">Качество оригинала</button>
                        <h3 class="moon-white text-md text-[18px] text-[#1B1B1B] mb-10ox">{{ relatedProduct.name }}</h3>
                        <p class="moon-white text-[#777] text-[16px]">{{ relatedProduct.code ? relatedProduct.code + ' • ' : '' }}{{ relatedProduct.brand }}</p>
                    </div>
                    <div class="w-[70%] md:w-[25%] hidden lg:block">
                        <div class="flex items-center text-[#777] text-[14px] mb-[10px]">
                            <svg width="17" height="13" viewBox="0 0 17 13" class="mr-[7px]" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z"
                                    fill="#10E125" />
                            </svg>
                            {{ relatedProduct.inStock ? 'Товар в наличии' : 'Товар под заказ' }}
                        </div>
                        <div class="text-gray-500 text-sm">Забрать завтра <br>
                            <div class="text-[#0A49BC]">с 10:00 до 22:00</div>
                        </div>
                    </div>
                    <div class="w-[70%] md:w-[15%] absolute md:static bottom-[35px] left-[24%]">
                        <span v-if="relatedProduct.price" class="text-[24px] font-bold whitespace-nowrap">{{ relatedProduct.price }} ₽</span>
                        <button v-else @click="openPriceRequestModal(relatedProduct)" class="w-full bg-[#0A49BC] hover:bg-[#083FA4] text-white rounded-[10px] text-[14px] leading-[20px] font-medium p-[8px_12px] flex items-center justify-center transition-colors duration-200">
                            <svg width="16" height="16" viewBox="0 0 24 24" class="mr-[8px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Узнать цену
                        </button>
                    </div>
                    <div class="w-[50px] relative">
                        <RouterLink :to="`/product/${relatedProduct.id}`"
                            class="absolute bottom-[-7px] md:static bg-[#0A49BC] hover:bg-[#083FA4] w-[50px] h-[50px] rounded-[15px] text-center">
                            <svg width="22" class="inline-block" height="22" viewBox="0 0 22 22" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.999559 11.0004H21.0004M21.0004 11.0004L11.8334 1.83337M21.0004 11.0004L11.8334 20.1675"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </RouterLink>
                    </div>
                </div>
                
                <div v-if="relatedProducts.length === 0" class="text-center text-[#777] py-[40px]">
                    Совместимые товары не найдены
                </div>
            </div>
        </div>
        
        <div class="x-ident" v-if="har == 1 && !showAllRelated && remainingRelatedCount > 0">
            <a href="#" @click.prevent="showMoreRelated"
                class="border border-[#0A49BC] hover:bg-[#083FA4] hover:text-[#fff] w-[190px] md:w-[254px] rounded-[10px] text-[#0A49BC] text-[14px] md:text-[20px] text-center p-[16px] md:p-[20px] uppercase mt-[-10px] md:mt-[24px] block mx-[auto] mb-[10px]">Смотреть
                еще</a>
            <div class="text-center text-[#777] text-[12px] md:text-[16px]">
                Ещё {{ remainingRelatedCount }} {{ remainingRelatedCount === 1 ? 'товар' : remainingRelatedCount < 5 ? 'товара' : 'товаров' }} в категории <span class="text-[#0A49BC]">«Совместимые»</span>
            </div>
        </div>

        <div class="x-ident mb-[50px]" v-if="har == 2">
            <div v-for="property in productProperties" :key="property.id" 
                 class="max-w-[550px] flex justify-between py-[15px] border-b border-b-[#C9C9C9]">
                <span class="text-[#777]">{{ property.caption }}</span>
                <div class="w-[76px] text-right">{{ property.value }}</div>
            </div>
            <div v-if="productProperties.length === 0" class="max-w-[550px] flex justify-between py-[15px] border-b border-b-[#C9C9C9]">
                Характеристики не указаны
            </div>
        </div>
        
        <div class="x-ident mb-[50px]" v-if="har == 5 && isUcatsProduct">
            <div v-if="pricesLoading" class="flex justify-center items-center py-[40px]">
                <BaseLoader size="large" show-text text="Загрузка предложений цен..." />
            </div>
            <div v-else-if="pricesError" class="text-center text-red-500 py-[40px]">
                Ошибка загрузки предложений: {{ pricesError }}
            </div>
            <div v-else-if="hasOffers && priceOffers.length">
                <div class="mb-[20px] text-[#777]">
                    Найдено {{ totalOffers }} {{ totalOffers === 1 ? 'предложение' : totalOffers < 5 ? 'предложения' : 'предложений' }}
                </div>
                
                <div class="space-y-4">
                    <div v-for="(offer, index) in priceOffers" :key="index" 
                         class="border border-[#F3F3F3] rounded-[10px] p-[20px] hover:border-[#0A49BC] transition-colors">
                        <div class="flex justify-between items-start mb-[10px]">
                            <div class="flex-1">
                                <h4 class="text-[16px] font-medium text-[#1B1B1B] mb-[5px]">{{ offer.name }}</h4>
                                <div class="text-[14px] text-[#777] mb-[10px]">
                                    {{ offer.article }} • {{ offer.manufacturer }}
                                </div>
                                <div class="text-[14px] text-[#777]">
                                    {{ offer.storage_name }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-[20px] font-bold text-[#0A49BC] mb-[5px]" v-html="offer.price_formatted"></div>
                                <div v-if="offer.exist > 0" class="flex items-center text-[12px] text-[#10E125]">
                                    <svg width="12" height="9" viewBox="0 0 17 13" class="mr-[5px]" fill="none">
                                        <path d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z" fill="#10E125"/>
                                    </svg>
                                    В наличии: {{ offer.exist }} шт.
                                </div>
                                <div v-else class="text-[12px] text-[#E12510]">Под заказ</div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center text-[12px] text-[#777] pt-[10px] border-t border-[#F3F3F3]">
                            <div class="flex space-x-4">
                                <span>Срок: {{ offer.time_to_exe }} {{ offer.time_to_exe === 1 ? 'день' : offer.time_to_exe < 5 ? 'дня' : 'дней' }}</span>
                                <span>Вероятность: {{ offer.probability }}%</span>
                                <span>Мин. заказ: {{ offer.min_order }} шт.</span>
                            </div>
                            <button class="bg-[#0A49BC] hover:bg-[#083FA4] text-white px-[15px] py-[5px] rounded-[5px] text-[12px]">
                                Заказать
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="text-center text-[#777] py-[40px]">
                Предложения цен не найдены
            </div>
        </div>
        <div class="x-ident mb-[50px]" v-if="har == 4">
            <div class="max-w-[712px] mt-[30px]">
                <div v-if="product.description" v-html="product.description"></div>
                <div v-else class="text-[#777]">Описание товара отсутствует</div>
                
                <h3 v-if="product.manufacturer" class="my-[50px] text-[22px] font-bold">О производителе {{ product.manufacturer }}</h3>
                <div v-if="product.manufacturer" class="text-[#777]">
                    Информация о производителе {{ product.manufacturer }}
                </div>
            </div>
        </div>



    </div>

    <div class="x-ident">
        <div class="flex justify-between md:mt-[115px] md:mb-[50px] mb-[25px] mt-[135px]">
            <h2 class="title text-[19px] md:text-[50px]">Сопутствующие</h2>
            <a v-if="relatedProducts.length > 0" href="#" class="flex items-center text-[#0A49BC] hover:underline text-[16px] ">Смотреть все

                <svg width="23" height="22" viewBox="0 0 23 22" class="ml-[10px]" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M0.786953 11.0002H22.0002M22.0002 11.0002L12.2774 1.27744M22.0002 11.0002L12.2774 20.7229"
                        stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round" />
                </svg></a>
        </div>
    </div>
    <div v-if="relatedProducts.length > 0"
        class="md:~md/lg:~px-[24px]/[100px] lg:~lg:~px-[100px]/[150px] mx-auto md:max-w-[1920px] w-full overflow-auto custom-scroll grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-[10px] md:gap-[20px] related-grid"
    >
        <ProductCard
            v-for="(product, index) in relatedProducts"
            :key="index"
            :product
        />
    </div>
    
    <div v-else class="x-ident text-center text-[#777] py-[40px]">
        Сопутствующие товары не найдены
    </div>

    <!-- Модалка запроса цены -->
    <div v-if="showPriceRequestModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-[20px]">
        <div class="bg-white rounded-[20px] max-w-[500px] w-full max-h-[90vh] overflow-y-auto">
            <div class="p-[30px]">
                <div class="flex justify-between items-center mb-[25px]">
                    <h3 class="text-[24px] font-bold text-[#1B1B1B]">Запрос цены</h3>
                    <button @click="closePriceRequestModal" class="text-[#777] hover:text-[#1B1B1B] transition-colors">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                
                <div v-if="selectedProductForPrice" class="mb-[25px] p-[20px] bg-[#F8F9FF] rounded-[15px] border border-[#E5E5E5]">
                    <div class="flex items-center gap-[15px]">
                        <img :src="selectedProductForPrice.image || 'https://kadotex.ru/images/products/no-photo.jpg'" 
                             :alt="selectedProductForPrice.name" 
                             class="w-[60px] h-[60px] object-cover rounded-[10px]">
                        <div>
                            <h4 class="text-[16px] font-medium text-[#1B1B1B] mb-[5px]">{{ selectedProductForPrice.name }}</h4>
                            <p class="text-[14px] text-[#777]">{{ selectedProductForPrice.code }} • {{ selectedProductForPrice.brand }}</p>
                        </div>
                    </div>
                </div>
                
                <form @submit.prevent="submitPriceRequest" class="space-y-[20px]">
                    <div>
                        <label for="phone" class="block text-[14px] font-medium text-[#1B1B1B] mb-[8px]">Телефон *</label>
                        <input type="tel" id="phone" v-model="priceRequestForm.phone" required
                               placeholder="+7 (999) 999-99-99"
                               class="w-full p-[15px] border border-[#E5E5E5] rounded-[10px] focus:border-[#0A49BC] focus:outline-none transition-colors">
                    </div>
                    
                    <div>
                        <label for="name" class="block text-[14px] font-medium text-[#1B1B1B] mb-[8px]">Имя</label>
                        <input type="text" id="name" v-model="priceRequestForm.name"
                               placeholder="Ваше имя"
                               class="w-full p-[15px] border border-[#E5E5E5] rounded-[10px] focus:border-[#0A49BC] focus:outline-none transition-colors">
                    </div>
                    
                    <div>
                        <label for="comment" class="block text-[14px] font-medium text-[#1B1B1B] mb-[8px]">Комментарий</label>
                        <textarea id="comment" v-model="priceRequestForm.comment" rows="3"
                                  placeholder="Дополнительная информация"
                                  class="w-full p-[15px] border border-[#E5E5E5] rounded-[10px] focus:border-[#0A49BC] focus:outline-none transition-colors resize-none"></textarea>
                    </div>
                    
                    <div class="flex gap-[15px] pt-[10px]">
                        <button type="submit" 
                                class="flex-1 bg-[#0A49BC] hover:bg-[#083FA4] text-white py-[15px] rounded-[10px] font-medium transition-colors">
                            Отправить запрос
                        </button>
                        <button type="button" @click="closePriceRequestModal"
                                class="button flex-1 bg-white border border-[#E5E5E5] text-[#777] py-[15px] rounded-[10px] font-medium hover:bg-[#F8F9FF] transition-colors">
                            Отмена
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { ref, computed, watch, nextTick } from "vue";
import { RouterLink } from 'vue-router';
import type { IProductDetailed, IUcatsProductDetailed } from '@/shared/types/product';
import type { IUcatsPriceResponse, IUcatsPriceOffer, IUcatsBestPrice } from '@/shared/types';
import { getImageUrl } from '@/shared/config/api';
import { adaptRelatedProductForCard } from '@/shared/utils/productAdapter';
import { useFavorites } from '@/shared/composables';
import { useCartStore } from '@/App/store/cart';
import { BaseLoader } from '@/shared/ui';
import ProductCard from '@/widgets/cards/ProductCard.vue';

interface Props {
  product: IProductDetailed | IUcatsProductDetailed;
  ucatsPrices?: IUcatsPriceResponse | null;
  pricesLoading?: boolean;
  pricesError?: string | null;
  bestPrice?: IUcatsBestPrice | null;
  priceOffers?: IUcatsPriceOffer[];
  totalOffers?: number;
  hasOffers?: boolean;
  isUcatsProduct?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  ucatsPrices: null,
  pricesLoading: false,
  pricesError: null,
  bestPrice: null,
  priceOffers: () => [],
  totalOffers: 0,
  hasOffers: false,
  isUcatsProduct: false
});

const har = ref(1);
const mainSliderIndex = ref(0);

const mainSliderImages = computed(() => {
  if (!props.product.images?.length) {
    return ['/images/product.png'];
  }
  return props.product.images.map(img => getImageUrl(img.url));
});

const thumbnailImages = computed(() => {
  if (mainSliderImages.value.length <= 1) return [];
  
  return mainSliderImages.value.filter((_, index) => index !== mainSliderIndex.value);
});

const shouldShowThumbnails = computed(() => {
  return mainSliderImages.value.length > 1;
});

const dependentImage = computed(() => {
  return mainSliderImages.value[mainSliderIndex.value];
});

const currentPrice = computed(() => {
  if (props.isUcatsProduct && props.bestPrice) {
    return {
      price: props.bestPrice.price,
      price_formatted: props.bestPrice.price_formatted,
      exist: props.bestPrice.exist,
      time_to_exe: props.bestPrice.time_to_exe,
      price_crossed_out: 0,
      price_crossed_out_formatted: ''
    };
  }
  
  if (!props.product.price_offers?.length) return null;
  return props.product.price_offers[0];
});

const canAddToCart = computed(() => {
  const hasStock = currentPrice.value && currentPrice.value.exist > 0;
  
  const hasValidPrice = currentPrice.value && currentPrice.value.price > 0;
  
  return hasStock && hasValidPrice;
});

const productProperties = computed(() => {
  return props.product.properties || [];
});

const productStickers = computed(() => {
  return props.product.stickers || [];
});

const relatedProducts = computed(() => {
  if (!props.product.related_products?.length) return [];
  
  const isUcatsProduct = 'ucats_data' in props.product;
  
  return props.product.related_products.map((relatedProduct, _) => {
    if (isUcatsProduct) {
      const adaptedProduct = adaptRelatedProductForCard(relatedProduct, props.product as IUcatsProductDetailed);
      return adaptedProduct;
    } else {
      const adaptedProduct = adaptRelatedProductForCard(relatedProduct);
      return adaptedProduct;
    }
  });
});

const showAllRelated = ref(false);
const visibleRelatedProducts = computed(() => {
  if (showAllRelated.value || relatedProducts.value.length <= 4) {
    return relatedProducts.value;
  }
  return relatedProducts.value.slice(0, 4);
});

const remainingRelatedCount = computed(() => {
  return Math.max(0, relatedProducts.value.length - 4);
});

function showMoreRelated() {
  showAllRelated.value = true;
}

const addToCart = ref(false);
function addCart() {
    addToCart.value = !addToCart.value;
}

const count = ref(1);
function increment() {
    count.value++;
}
function decrement() {
    if (count.value > 1) {
        count.value--;
    }
}

var mes = ref(false)
function toggleMes() {
    mes.value = !mes.value;
}

const { toggleFavorite, loading: favoritesLoading, isFavorite } = useFavorites();

const productId = computed(() => {
  console.log(`🔍 [PRODUCT] Анализ ID товара:`, {
    id: props.product.id,
    article: props.product.article,
    isUcatsProduct: props.isUcatsProduct,
    source: (props.product as any).source,
    fullProduct: props.product
  });
  
  // Проверяем является ли товар UCats товаром по ID или флагу
  const isUcatsProduct = props.isUcatsProduct || 
    (typeof props.product.id === 'string' && props.product.id.startsWith('ucats_'));
  
  if (isUcatsProduct) {
    // Для UCats товаров ID уже содержит правильный идентификатор
    if (props.product.id && props.product.id !== null && props.product.id !== undefined && props.product.id !== '') {
      const stringId = props.product.id.toString();
      console.log(`✅ [PRODUCT] UCats товар с ID:`, stringId);
      return stringId;
    } else if (props.product.article) {
      // Фоллбэк на article для UCats товаров
      const articleAsId = `ucats_${props.product.article}`;
      console.log(`🔄 [PRODUCT] UCats товар без ID, используем article:`, articleAsId);
      return articleAsId;
    }
  }
  
  // Для обычных товаров
  const result = typeof props.product.id === 'string' ? parseInt(props.product.id) : props.product.id;
  console.log(`📦 [PRODUCT] Обычный товар ID:`, result);
  return result;
});

const isProductFavorite = computed(() => {
  return isFavorite(productId.value);
});

async function toggleFav() {
  console.log(`🖱️ [PRODUCT] Нажата кнопка избранного для товара ID:`, productId.value);
  console.log(`📊 [PRODUCT] Текущее состояние - в избранном:`, isProductFavorite.value);
  
  const result = await toggleFavorite(productId.value);
  
  console.log(`📋 [PRODUCT] Результат операции:`, result);
  console.log(`📊 [PRODUCT] Новое состояние - в избранном:`, isProductFavorite.value);
}

function nextMainSlider() {
    mainSliderIndex.value = (mainSliderIndex.value + 1) % mainSliderImages.value.length;
}

function prevMainSlider() {
    mainSliderIndex.value = (mainSliderIndex.value - 1 + mainSliderImages.value.length) % mainSliderImages.value.length;
}


function setMainSliderIndexFromThumbnail(thumbnailIndex: number) {
    const thumbnailImage = thumbnailImages.value[thumbnailIndex];
    const realIndex = mainSliderImages.value.findIndex(img => img === thumbnailImage);
    if (realIndex !== -1) {
        mainSliderIndex.value = realIndex;
    }
}

const cartStore = useCartStore();
const cartLoading = cartStore.loading;
const cartError = cartStore.error;
const addProductToCart = cartStore.addProductToCart;
const clearError = () => { cartStore.error = null; };

const showSuccessMessage = ref(false);
const successMessage = ref('');

// Состояние для модалки запроса цены
const showPriceRequestModal = ref(false);
const selectedProductForPrice = ref<any>(null);

// Форма запроса цены
const priceRequestForm = ref({
    phone: '',
    name: '',
    comment: ''
});

async function handleAddToCart() {
    clearError();
    
    const success = await addProductToCart(props.product, count.value);
    if (success) {
        await cartStore.fetchCartInfo();
        successMessage.value = `Товар "${props.product.name}" (${count.value} шт.) добавлен в корзину`;
        showSuccessMessage.value = true;
        setTimeout(() => {
            showSuccessMessage.value = false;
        }, 3000);
        addToCart.value = false;
        count.value = 1;
    }
}

async function handleCheckout() {
    await handleAddToCart();
    if (!cartError) {
        console.log('Переход к оформлению заказа');
    }
}

// Функция открытия модалки запроса цены
function openPriceRequestModal(product: any) {
    selectedProductForPrice.value = product;
    showPriceRequestModal.value = true;
}

// Функция закрытия модалки запроса цены
function closePriceRequestModal() {
    showPriceRequestModal.value = false;
    selectedProductForPrice.value = null;
    // Очищаем форму
    priceRequestForm.value = {
        phone: '',
        name: '',
        comment: ''
    };
}

// Функция отправки запроса цены
async function submitPriceRequest() {
    try {
        // Здесь будет логика отправки запроса на сервер
        console.log('Отправка запроса цены:', {
            product: selectedProductForPrice.value,
            form: priceRequestForm.value
        });
        
        // Показываем сообщение об успехе
        alert('Запрос отправлен! Мы свяжемся с вами в ближайшее время.');
        
        // Закрываем модалку
        closePriceRequestModal();
    } catch (error) {
        console.error('Ошибка отправки запроса:', error);
        alert('Произошла ошибка при отправке запроса. Попробуйте еще раз.');
    }
}
declare global {
  interface Window {
    Ya?: {
      share2?: (element: HTMLElement, options?: any) => void
    }
  }
}

watch(mes, async (val) => {
  if (val) {
    await nextTick();
    const target = document.querySelector('.ya-share2') as HTMLElement;
    if (target && window.Ya?.share2) {
      window.Ya.share2(target, {
        content: {
          url: window.location.href,
          title: document.title,
        },
        theme: {
            services: 'messenger,vkontakte,odnoklassniki,telegram,whatsapp,copy',
            size: 'm', 
            bare: false,
        },
      });
    }
  }
});


</script>

<style scoped>
@media (max-width: 899.98px) {
	.related-grid {
		padding-left: 15px !important;
		padding-right: 15px !important;
	}
    .x-ident {
	padding-left: 10px !important;
	padding-right: 10px !important;
    }
}

@media (min-width: 1366px) {
	.x-ident {
		margin-left: 0;
		margin-right: 0;
		padding-left: clamp(100px, -836.97px + 68.59vw, 480px) !important;
		padding-right: clamp(100px, -836.97px + 68.59vw, 480px) !important;
	}
}
</style>
<style>
.fav:hover svg {
    fill: #fff;
}

@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
.ya-share2__list.ya-share2__list_direction_horizontal {
    display: flex;
    flex-direction: column;
}
.ya-share2__list.ya-share2__list_direction_horizontal > .ya-share2__item > .ya-share2__link > .ya-share2__title {
    display: block !important;
}
.ya-share2__link {
    display: flex !important;
    align-items: center !important;
    margin-bottom: 5px !important;
}

</style>