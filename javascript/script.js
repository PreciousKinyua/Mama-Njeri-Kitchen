document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".main-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const isOpen = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(isOpen));
      toggle.setAttribute("aria-label", isOpen ? "Close navigation" : "Open navigation");
    });
    nav.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
      nav.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
    }));
  }

  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();

  const dateInput = document.getElementById("booking_date");
  if (dateInput) {
    const today = new Date();
    const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString().slice(0, 10);
    dateInput.min = localToday;
  }

  const form = document.getElementById("reservationForm");
  const feedback = document.getElementById("formFeedback");
  if (form) {
    form.addEventListener("submit", event => {
      feedback.textContent = "";
      const name = form.elements.name.value.trim();
      const phone = form.elements.phone.value.trim();
      const guests = Number(form.elements.guests.value);
      const bookingDate = form.elements.booking_date.value;

      if (name.length < 2) {
        event.preventDefault();
        feedback.textContent = "Please enter your full name.";
        form.elements.name.focus();
      } else if (phone.replace(/\D/g, "").length < 7) {
        event.preventDefault();
        feedback.textContent = "Please enter a valid phone number.";
        form.elements.phone.focus();
      } else if (!Number.isInteger(guests) || guests < 1 || guests > 8) {
        event.preventDefault();
        feedback.textContent = "Please select between 1 and 8 guests.";
        form.elements.guests.focus();
      } else if (!bookingDate || bookingDate < dateInput.min) {
        event.preventDefault();
        feedback.textContent = "Please choose today or a future date.";
        form.elements.booking_date.focus();
      } else if (!form.reportValidity()) {
        event.preventDefault();
      }
    });
  }
});
