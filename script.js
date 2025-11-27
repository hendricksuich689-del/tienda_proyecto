document.addEventListener("DOMContentLoaded", () => {
  const enlaces = document.querySelectorAll("nav a");
  enlaces.forEach(e => {
    e.addEventListener("click", () => {
      e.style.color = "#ff9aa2";
      setTimeout(() => { e.style.color = "#555"; }, 400);
    });
  });
});