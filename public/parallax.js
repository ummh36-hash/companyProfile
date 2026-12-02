 // Hero Parallax Effect on Scroll
 const hero = document.getElementById('home');
 const pxItems = document.querySelectorAll('.px');
 const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 let ticking = false;

 function updateParallax() {
     const y = window.scrollY;
     if (y <= hero.offsetHeight) {
         pxItems.forEach(el => {
             const speed = parseFloat(el.dataset.speed) || 0;
             const rot = el.dataset.rot ? ` rotate(${el.dataset.rot})` : '';
             el.style.transform = `translate3d(0, ${y * speed}px, 0)${rot}`;
         });
     }
     ticking = false;
 }

 if (!reduceMotion) {
     window.addEventListener('scroll', () => {
         if (!ticking) {
             requestAnimationFrame(updateParallax);
             ticking = true;
         }
     }, {
         passive: true
     });
     updateParallax();
 }