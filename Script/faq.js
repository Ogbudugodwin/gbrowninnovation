const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('show');
});



const faqQuestions = document.querySelectorAll('.faq-question');

// Open the first FAQ card by default
if (faqQuestions.length > 0) {
    faqQuestions[0].parentElement.classList.add('active');
}

faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
        const parent = question.parentElement;
        parent.classList.toggle('active');
    });
});