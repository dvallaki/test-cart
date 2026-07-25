document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel) return;

    const slides = [...carousel.querySelectorAll('[data-slide]')];
    const dots = [...carousel.querySelectorAll('[data-dot]')];
    let index = 0;
    let timer;

    const show = (next) => {
        slides[index].classList.add('opacity-0', 'pointer-events-none');
        dots[index].classList.replace('bg-stone-900', 'bg-stone-300');

        index = next;

        slides[index].classList.remove('opacity-0', 'pointer-events-none');
        dots[index].classList.replace('bg-stone-300', 'bg-stone-900');
    };

    const restart = () => {
        clearInterval(timer);
        timer = setInterval(() => show((index + 1) % slides.length), 5000);
    };

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            if (i !== index) show(i);
            restart();
        });
    });

    restart();
});
