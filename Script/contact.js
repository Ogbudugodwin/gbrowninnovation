const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('show');
});









window.addEventListener('DOMContentLoaded', () => {
  const contactWrapper = document.querySelector('.contact-wrapper');
  
  // Slight delay for a smooth effect
  setTimeout(() => {
    contactWrapper.classList.add('active');
  }, 100); 
});
