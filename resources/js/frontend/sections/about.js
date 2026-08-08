/**
 * ==========================================================
 * NAKA HOME DEKOR
 * About Section Animation
 * Version : 1.0.0
 * ==========================================================
 */

class AboutSection {

    constructor() {

        this.section = document.querySelector('#about');

        if (!this.section) return;

        this.image = this.section.querySelector('.about__image-wrapper');

        this.experience = this.section.querySelector('.about__experience');

        this.features = this.section.querySelectorAll('.about__feature');

        this.timeline = this.section.querySelectorAll('.about__timeline-item');

        this.shape = this.section.querySelector('.about__shape');

        this.init();

    }

    init() {

        this.prepare();

        this.observe();

        this.floatingShape();

        this.floatingCard();

    }

    prepare() {

        if (this.image) {

            this.image.style.opacity = "0";

            this.image.style.transform =
                "translateY(60px) scale(1.08)";

            this.image.style.filter =
                "blur(8px)";

            this.image.style.transition =
                "all .9s cubic-bezier(.22,.61,.36,1)";

        }

        if (this.experience) {

            this.experience.style.opacity = "0";

            this.experience.style.transform =
                "translateY(40px)";

            this.experience.style.transition =
                "all .7s ease";

        }

        this.features.forEach((item)=>{

            item.style.opacity="0";

            item.style.transform="translateY(40px)";

            item.style.transition=
                "all .65s ease";

        });

        this.timeline.forEach((item)=>{

            item.style.opacity="0";

            item.style.transform=
                "translateY(30px)";

            item.style.transition=
                "all .6s ease";

        });

    }

    observe(){

        const observer = new IntersectionObserver((entries)=>{

            entries.forEach(entry=>{

                if(!entry.isIntersecting) return;

                this.reveal();

                observer.unobserve(entry.target);

            });

        },{

            threshold:.25

        });

        observer.observe(this.section);

    }

    reveal(){

        if(this.image){

            this.image.style.opacity="1";

            this.image.style.transform=
                "translateY(0) scale(1)";

            this.image.style.filter=
                "blur(0)";

        }

        setTimeout(()=>{

            if(this.experience){

                this.experience.style.opacity="1";

                this.experience.style.transform=
                    "translateY(0)";

            }

        },250);

        this.features.forEach((item,index)=>{

            setTimeout(()=>{

                item.style.opacity="1";

                item.style.transform=
                    "translateY(0)";

            },400+(index*140));

        });

        this.timeline.forEach((item,index)=>{

            setTimeout(()=>{

                item.style.opacity="1";

                item.style.transform=
                    "translateY(0)";

            },900+(index*180));

        });

    }

    floatingShape(){

        if(!this.shape) return;

        let angle=0;

        const animate=()=>{

            angle+=0.008;

            const y=Math.sin(angle)*8;

            const r=Math.sin(angle*.7)*2;

            this.shape.style.transform=
                `translateY(${y}px) rotate(${r}deg)`;

            requestAnimationFrame(animate);

        }

        animate();

    }

    floatingCard(){

        if(!this.experience) return;

        let angle=0;

        const animate=()=>{

            angle+=0.01;

            const y=Math.sin(angle)*6;

            this.experience.style.translate=
                `0 ${y}px`;

            requestAnimationFrame(animate);

        }

        animate();

    }

}

import { onReady } from '../utils/dom.js';

onReady(() => {
    new AboutSection();
});