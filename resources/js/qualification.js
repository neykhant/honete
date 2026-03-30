document.addEventListener("DOMContentLoaded", function () {
  var swiper = new Swiper(".mySwipers-qualification", {
    slidesPerView: 1,
    breakpoints: {
      540: {
        slidesPerView: 2,
      },
      640: {
        slidesPerView: 2,
      },
      1024: {
        slidesPerView: 3,
      },
      1280: {
        slidesPerView: 3,
      },
      1366: {
        slidesPerView: 4,
      },
      1680: {
        slidesPerView: 5,
      },
    },
    spaceBetween: 20,
    freeMode: false,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });
});
