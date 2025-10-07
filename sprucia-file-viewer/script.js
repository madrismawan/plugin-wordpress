document.addEventListener("DOMContentLoaded", function () {
  const links = document.querySelectorAll(".doc-viewer-link");
  const modals = document.querySelectorAll(".doc-viewer-modal");

  links.forEach(link => {
    link.addEventListener("click", () => {
      const target = document.getElementById(link.dataset.target);
      if (target) target.style.display = "flex";
    });
  });

  modals.forEach(modal => {
    const closeBtn = modal.querySelector(".doc-viewer-close");
    const backdrop = modal.querySelector(".doc-viewer-backdrop");

    const closeModal = () => (modal.style.display = "none");

    closeBtn.addEventListener("click", closeModal);
    backdrop.addEventListener("click", closeModal);
  });
});
