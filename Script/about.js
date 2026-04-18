const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('show');
});




function animateCircles() {
  const circles = document.querySelectorAll('.circle');
  circles.forEach(circle => {
    const percentage = circle.getAttribute('data-percent');
    let count = 0;
    let span = circle.querySelector('span');

    let interval = setInterval(() => {
      if (count < percentage) {
        count++;
        span.textContent = count + '%';
      } else {
        clearInterval(interval);
      }
    }, 20);
  });
}

// Trigger animation on scroll
window.addEventListener('scroll', () => {
  const section = document.getElementById('services');
  const sectionPos = section.getBoundingClientRect().top;
  const screenPos = window.innerHeight / 1.3;

  if (sectionPos < screenPos) {
    animateCircles();
  }
});





  let slideIndex = 0;
  const slides = document.querySelectorAll(".testimonial-slide");

  function showSlides() {
    slides.forEach((slide, i) => {
      slide.classList.remove("active");
    });
    slideIndex++;
    if (slideIndex > slides.length) slideIndex = 1;
    slides[slideIndex - 1].classList.add("active");
    setTimeout(showSlides, 5000); // Change every 5 seconds
  }

  document.addEventListener("DOMContentLoaded", showSlides);

