import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';
import './bootstrap.js';
import 'bootstrap/dist/css/bootstrap.min.css';
import './styles/app.css';
import 'bootstrap';

// Barre pleine au scroll (uniquement si la page demande une nav transparente)
const nav = document.getElementById('mainNav');
if (nav && nav.classList.contains('nav-transparent')) {
    const onScroll = () => nav.classList.toggle('nav-scrolled', window.scrollY > 50);
    window.addEventListener('scroll', onScroll);
    onScroll();
}
console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
