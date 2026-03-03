document.addEventListener("DOMContentLoaded", () => {
  const yearSpan = document.getElementById("year");
  if (yearSpan) {
    yearSpan.textContent = new Date().getFullYear().toString();
  }

  const navToggle = document.querySelector(".nav-toggle");
  const navLinks = document.querySelector(".nav-links");

  if (navToggle && navLinks) {
    navToggle.addEventListener("click", () => {
      navLinks.classList.toggle("open");
    });

    navLinks.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        navLinks.classList.remove("open");
      });
    });
  }

  // Send Contact form message to WhatsApp number 9486625093
  const contactForm = document.querySelector(".contact-form");
  if (contactForm) {
    contactForm.addEventListener("submit", (event) => {
      event.preventDefault();
      const formData = new FormData(contactForm);
      const name = formData.get("fullName") || "";
      const email = formData.get("email") || "";
      const message = formData.get("message") || "";

      const lines = [
        "New website enquiry",
        "",
        name && `Name: ${name}`,
        email && `Email: ${email}`,
        message && `Message: ${message}`,
      ]
        .filter(Boolean)
        .join("\n");

      const encoded = encodeURIComponent(lines);
      // 91 is the country code for India
      const whatsappUrl = `https://wa.me/919486625093?text=${encoded}`;
      window.open(whatsappUrl, "_blank");
    });
  }
});
