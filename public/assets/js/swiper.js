
var swiper = new Swiper(".tagSlider", {
    spaceBetween: 10,
    loop: true,
    autoplay: {
        delay: 1,
    },
    speed: 15000,
    breakpoints: {
        0: {
            slidesPerView: 2.5,
        },

        480: {
            slidesPerView: 2.5,
        },

        768: {
            slidesPerView: 2.5,
        },

        1024: {
            slidesPerView: 3.5,
        },
        1280: {
            slidesPerView:4.5,
        },
    },
});




