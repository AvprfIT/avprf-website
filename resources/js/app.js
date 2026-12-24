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
    Menu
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
        Menu
    }
});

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
