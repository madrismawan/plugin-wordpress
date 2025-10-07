document.addEventListener("DOMContentLoaded", () => {
  const links = document.querySelectorAll(".pdf-link");

  links.forEach(link => {
    const file = link.dataset.file;
    const uid = link.dataset.uid;
    const redirect = link.dataset.redirect;
    const backdrop = document.getElementById(uid);
    const popup = backdrop.querySelector(".pdf-popup");
    const closeBtn = popup.querySelector(".pdf-close");
    const container = popup.querySelector(".pdf-container");
    const locked = popup.querySelector(".pdf-locked");

    link.addEventListener("click", async () => {
      container.innerHTML = ""; 
      backdrop.style.display = "flex";

      try {
        const pdf = await pdfjsLib.getDocument(file).promise;
        const totalPages = pdf.numPages;

        for (let i = 1; i <= totalPages; i++) {
          const page = await pdf.getPage(i);
          const viewport = page.getViewport({ scale: 1.5 });
          const canvas = document.createElement("canvas");
          const ctx = canvas.getContext("2d");
          canvas.height = viewport.height;
          canvas.width = viewport.width;

          await page.render({ canvasContext: ctx, viewport }).promise;

          if (i > 3) {
            canvas.classList.add("pdf-blur");
          }

          container.appendChild(canvas);
        }

        // tampilkan overlay jika halaman > 3
        if (totalPages > 3) {
          locked.style.display = "flex";
        }

      } catch (err) {
        container.innerHTML = `<p style="color:red;">Failed to load PDF.</p>`;
        console.error(err);
      }
    });

    closeBtn.addEventListener("click", () => {
      backdrop.style.display = "none";
      container.innerHTML = "";
      locked.style.display = "none";
    });

    backdrop.addEventListener("click", (e) => {
      if (e.target === backdrop) {
        backdrop.style.display = "none";
        container.innerHTML = "";
        locked.style.display = "none";
      }
    });
  });
});
