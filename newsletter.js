(function() {
    const newsletterForm = document.getElementById("newsletterForm");
    const messageModal = document.getElementById("messageModal");
    const modalText = document.getElementById("modalText");
    const closeModal = document.getElementById("closeModal");

    if (!newsletterForm || !messageModal || !modalText || !closeModal) return;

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

    newsletterForm.addEventListener("submit", function (e) {
        e.preventDefault();

        emailjs.sendForm("service_m1gcueo", "template_nqziurh", this)
            .then(function () {
                showModal("Thanks for subscribing! 🎉", true);
                newsletterForm.reset();
            }, function (error) {
                console.error(error);
                showModal("Subscription failed ❌ Please try again", false);
            });
    });
})();

