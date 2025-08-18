import Swiper from 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.mjs'

const swiper = new Swiper('.swiper', {
    // Optional parameters
    direction: 'horizontal',
    loop: true,

    // If we need pagination
    pagination: {
        el: '.swiper-pagination',
    },

    // Navigation arrows
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
});

const questions = document.querySelectorAll('.questions__item');

questions.forEach(question => {
  const button = question.querySelector('.questions__name').querySelector('button');
  button.addEventListener('click', () => {
      if (!question.classList.contains('active')) {
          question.classList.add('active')
          question.style.height = question.scrollHeight + 'px'
      } else {
          question.classList.remove('active')
          question.style.height = '105px'
      }
  });
});