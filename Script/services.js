const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('show');
});




document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.service-card');
  let animatedCards = new Set();

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !animatedCards.has(entry.target)) {
        animatedCards.add(entry.target);
        const index = Array.from(cards).indexOf(entry.target);

        setTimeout(() => {
          entry.target.classList.add('slide-in-right');
        }, index * 200);
      }
    });
  }, {
    threshold: 0.1
  });

  cards.forEach(card => {
    observer.observe(card);
  });
});
