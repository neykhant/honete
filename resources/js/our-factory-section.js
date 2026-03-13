// window.addEventListener('DOMContentLoaded',function(){
document.addEventListener("DOMContentLoaded", function () {

    var swiper = new Swiper(".hero-slider", {
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        loop: true,
        pagination: {
            el: ".swiper-pagination",
        },
    });
})