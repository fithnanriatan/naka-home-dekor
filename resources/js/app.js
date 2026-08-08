import './bootstrap';

import Alpine from 'alpinejs';

import * as AOSModule from '../vendor/frontend/aos/aos.js';
import * as GLightboxModule from '../vendor/frontend/glightbox/glightbox.min.js';
import * as CountUpModule from '../vendor/frontend/countup/countUp.min.js';

const getExport = (mod) => {
    if (!mod) return mod;
    if (mod.default) {
        return mod.default.default || mod.default;
    }
    return mod;
};

const AOS = getExport(AOSModule);
const GLightbox = getExport(GLightboxModule);
const CountUp = CountUpModule?.CountUp || getExport(CountUpModule);

if (typeof window !== 'undefined') {
    window.Alpine = Alpine;
    window.AOS = AOS;
    window.GLightbox = GLightbox;
    window.CountUp = CountUp;
    window.countUp = CountUp;
}

Alpine.start();

import './frontend/app';
import './frontend/sections/trusted';
import './frontend/sections/about';
import './frontend/components/stats';
