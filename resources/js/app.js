import {
    createIcons,
    Stethoscope,
    Microscope,
    GraduationCap,
    CalendarDays,
    UserRound,
    Pill,
    Bed,
    FileText,
    Search,
    Phone,
    Mail,
    MapPin,
    ChevronDown,
    ArrowRight,
    MoveRight,
    Menu,
    Plus,
    Circle,
    Globe
} from 'lucide';

createIcons({
    icons: {
        Stethoscope,
        Microscope,
        GraduationCap,
        CalendarDays,
        UserRound,
        Pill,
        Bed,
        FileText,
        Search,
        Phone,
        Mail,
        MapPin,
        ChevronDown,
        ArrowRight,
        MoveRight,
        Menu,
        Plus,
        Circle,
    Globe

    }
});
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, EffectFade } from 'swiper/modules';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

// Home page hero slider

document.addEventListener('DOMContentLoaded', () => {

    const heroSwiper = document.querySelector('.heroSwiper');

    if (heroSwiper) {

        new Swiper('.heroSwiper', {

            modules: [Navigation, Pagination, Autoplay, EffectFade],

            loop: true,

            effect: 'fade',

            speed: 1000,

            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },

            navigation:false,

            pagination: false,
            simulateTouch: true,
            allowTouchMove: true,
            grabCursor: true,

        });

    }

});


// mobile menu
document.addEventListener('DOMContentLoaded', () => {

    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('mobile-overlay');

    if (!toggle || !menu || !overlay) return;

    toggle.addEventListener('click', () => {
        menu.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    overlay.addEventListener('click', closeMenu);

    function closeMenu() {
        menu.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

});
