// Dark mode
const darkModeToggle = document.querySelector("#dark-mode-toggle");

darkModeToggle.addEventListener("click", function () {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        darkModeToggle.textContent = "☀️ Light mode";
    } else {
        darkModeToggle.textContent = "🌙 Dark mode";
    }
});

// Feedback op het contactformulier (staat alleen op index.php)
const contactForm = document.querySelector(".contact-form");

if (contactForm) {
    contactForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const naam = document.querySelector("#naam").value.trim();
        const bericht = document.querySelector("#bericht").value.trim();
        const feedback = document.querySelector("#form-feedback");

        if (naam === "" || bericht === "") {
            feedback.textContent = "Vul je naam en een bericht in.";
        } else {
            feedback.textContent = `Bedankt ${naam}, we nemen zo snel mogelijk contact met je op!`;
            contactForm.reset();
        }
    });
}
