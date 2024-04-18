// Галерея на главной
const indexGallery = new Splide('#indexGallery', {
    type: 'loop',
    autoHeight: true,
    perPage: 3,
    focus: 'center',
    autoplay: true,
    interval: 2500,
    pagination: false,
    arrows: false,
    easing: 'cubic-bezier(0.65, 0, 0.35, 1)',
    mediaQuery: 'min',
    breakpoints: {
        375: {
            perPage: 1,
        },
        768: {
            perPage: 2,
            autoWidth: true,
        },
        992: {
            perPage: 3,
        },
    },
});
indexGallery.mount();