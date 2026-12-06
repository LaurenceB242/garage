const nav = document.getElementById('mainNav');

if (nav && nav.classList.contains('nav-transparent')) {
    const onScroll = () => nav.classList.toggle('nav-scrolled', window.scrollY > 50);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}