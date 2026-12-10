(function() {
  const contactForm = document.getElementById("contactForm");
  const messageModal = document.getElementById("messageModal");
  const modalText = document.getElementById("modalText");
  const closeModal = document.getElementById("closeModal");

  if (!contactForm || !messageModal || !modalText || !closeModal) return;

  function showModal(message, isSuccess) {
    modalText.innerText = message;
    modalText.style.color = isSuccess ? "#A9682A" : "#000000";
    messageModal.classList.add("show");
  }

  closeModal.addEventListener("click", () => {
    messageModal.classList.remove("show");
  });

  // Close modal when clicking outside of it
  window.addEventListener("click", (e) => {
    if (e.target === messageModal) {
      messageModal.classList.remove("show");
    }
  });

  contactForm.addEventListener("submit", function(e) {
    e.preventDefault();

    emailjs.sendForm("service_0zsdzbv", "template_g4mwhwu", this)
      .then(function() {
        showModal("Message sent successfully! ✅", true);
        contactForm.reset();
      }, function(error) {
        console.error(error);
        showModal("Failed to send message ❌", false);
      });
  });
})();
