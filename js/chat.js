document.addEventListener("DOMContentLoaded", () => {
  const messages = document.getElementById("messages");
  const composer = document.querySelector(".composer");
  const input = document.getElementById("message");

  if (messages) {
    messages.scrollTop = messages.scrollHeight;
  }

  if (composer && input) {
    composer.addEventListener("submit", (event) => {
      if (!input.value.trim()) {
        event.preventDefault();
        input.focus();
      }
    });
  }
});
