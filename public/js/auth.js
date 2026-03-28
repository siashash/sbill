document.addEventListener("DOMContentLoaded", () => {
  const toggles = document.querySelectorAll("[data-toggle='password']");
  toggles.forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = document.querySelector(btn.dataset.target);
      if (!target) return;
      const isHidden = target.type === "password";
      target.type = isHidden ? "text" : "password";
      btn.textContent = isHidden ? "Hide" : "Show";
    });
  });

  const strengthBars = document.querySelectorAll("[data-strength]");
  const statusText = document.querySelector("[data-status]");

  strengthBars.forEach((bar) => {
    const input = document.querySelector(bar.dataset.target);
    if (!input) return;
    input.addEventListener("input", () => {
      const val = input.value;
      const score =
        (val.length >= 8) +
        /[A-Z]/.test(val) +
        /[0-9]/.test(val) +
        /[^A-Za-z0-9]/.test(val);
      const bars = bar.querySelectorAll("span");
      bars.forEach((b, i) => {
        b.classList.toggle("active", i < score);
      });
      if (statusText) {
        if (val.length === 0) {
          statusText.textContent = "Use 8+ chars with a mix of symbols.";
          statusText.classList.remove("error");
        } else if (score <= 1) {
          statusText.textContent = "Password is too weak.";
          statusText.classList.add("error");
        } else {
          statusText.textContent = "Nice. That looks secure.";
          statusText.classList.remove("error");
        }
      }
    });
  });
});
