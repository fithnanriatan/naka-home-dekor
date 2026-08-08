/*=========================================
Navbar Scroll Effect
=========================================*/

const header = document.querySelector(".header");

window.addEventListener("scroll", () => {

    if (window.scrollY > 60) {

        header.classList.add("scrolled");

    } else {

        header.classList.remove("scrolled");

    }

});
const sections = document.querySelectorAll("section[id]");
const navLinks = document.querySelectorAll(".navbar__link");

window.addEventListener("scroll", () => {

    let current = "";

    sections.forEach(section => {

        const sectionTop = section.offsetTop - 120;
        const sectionHeight = section.offsetHeight;

        if (pageYOffset >= sectionTop) {

            current = section.getAttribute("id");

        }

    });

    navLinks.forEach(link => {

        link.classList.remove("active");

        if (link.getAttribute("href") === `#${current}`) {

            link.classList.add("active");

        }

    });

});
document.querySelectorAll('.navbar__link').forEach(link => {

    link.addEventListener('click', function(e){

        const href = this.getAttribute("href");

        if(!href.startsWith("#")) return;

        e.preventDefault();

        document.querySelector(href).scrollIntoView({

            behavior:"smooth"

        });

    });

});