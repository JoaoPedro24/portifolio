import { createApp } from 'vue';
import ContactForm from './components/ContactForm.vue';

const form = document.getElementById('contact-form');

if (form) {
    const { privacy, action, labels } = form.dataset;

    createApp(ContactForm, { privacyUrl: privacy, action, labels: JSON.parse(labels) }).mount(form);
}

const root = document.documentElement;
const navbar = document.getElementById('navbar');
const menuButton = document.getElementById('menu-toggle');
const menu = document.getElementById('menu');
const themeButton = document.getElementById('theme-toggle');

// Tema claro/escuro
const labelTheme = () => (themeButton.textContent = root.classList.contains('light') ? `☾ ${themeButton.dataset.light}` : `☀ ${themeButton.dataset.dark}`);
themeButton.addEventListener('click', () => {
    const light = root.classList.toggle('light');

    try {
        localStorage.setItem('theme', light ? 'light' : 'dark');
    } catch {}

    labelTheme();
});
labelTheme();

// Menu do celular
const setMenu = (open) => {
    menu.classList.toggle('open', open);
    menuButton.setAttribute('aria-expanded', String(open));
};
menuButton.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
menu.addEventListener('click', (event) => event.target.closest('a') && setMenu(false));
addEventListener('keydown', (event) => event.key === 'Escape' && setMenu(false));

// Navbar recolhe ao descer e volta ao subir; barra de rolagem aparece só durante o uso
let lastY = scrollY;
let idle;
addEventListener(
    'scroll',
    () => {
        const down = scrollY > lastY && scrollY > 100;
        navbar.classList.toggle('navbar-hidden', down && !menu.classList.contains('open') && !navbar.matches(':focus-within'));
        lastY = scrollY;

        root.classList.add('scrolling');
        clearTimeout(idle);
        idle = setTimeout(() => root.classList.remove('scrolling'), 800);
    },
    { passive: true },
);
navbar.addEventListener('focusin', () => navbar.classList.remove('navbar-hidden'));

// Destaca no menu a seção visível
const spy = new IntersectionObserver(
    (entries) =>
        entries
            .filter((entry) => entry.isIntersecting)
            .forEach((entry) =>
                document.querySelectorAll('[data-section]').forEach((link) => {
                    link.toggleAttribute('aria-current', link.dataset.section === entry.target.id);
                }),
            ),
    { rootMargin: '-30% 0px -60% 0px' },
);
document.querySelectorAll('section[id]').forEach((section) => spy.observe(section));

// Seções surgem ao entrar na tela (só para quem não pediu menos movimento)
if (matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const reveal = new IntersectionObserver((entries) =>
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('reveal-hidden');
                reveal.unobserve(entry.target);
            }
        }),
    );

    document.querySelectorAll('.reveal').forEach((element) => {
        if (element.getBoundingClientRect().top > innerHeight) {
            element.classList.add('reveal-hidden');
            reveal.observe(element);
        }
    });
}
