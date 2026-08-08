/* ===========================================================
   NAKA HOME DEKOR
   Global Animations
   Version 1.0
=========================================================== */

document.addEventListener("DOMContentLoaded", () => {

    /* =======================================================
       AOS
    ======================================================= */

    if (typeof AOS !== "undefined") {

        AOS.init({

            duration: 900,

            delay: 100,

            once: true,

            mirror: false,

            easing: "ease-out-cubic",

            offset: 80,

            disable: false

        });

    }

});