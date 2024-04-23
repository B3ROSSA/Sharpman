// Галерея на главной
const indexGallery = new Splide('#indexGallery', {
    type: 'loop',
    autoHeight: true,
    focus: 'center',
    autoplay: true,
    interval: 2500,
    pagination: false,
    arrows: false,
    easing: 'cubic-bezier(0.65, 0, 0.35, 1)',
    perPage: 3,
    mediaQuery: 'min',
    breakpoints: {
        360: {
            perPage: 1,
        },
        576: {
            perPage: 2,
        },
        996: {
            perPage: 3,
        },
    },
});
indexGallery.mount();