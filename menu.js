// simple mobile menu toggle
document.addEventListener("DOMContentLoaded", function () {
  const btn = document.getElementById("mobileBtn");
  const menu = document.getElementById("mobileMenu");

  if (!btn || !menu) return;

  btn.addEventListener("click", function (e) {
    e.stopPropagation();
    menu.style.display = menu.style.display === "block" ? "none" : "block";
  });

  // close when clicking outside
  document.addEventListener("click", function () {
    if (menu.style.display === "block") menu.style.display = "none";
  });
});
