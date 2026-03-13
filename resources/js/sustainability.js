window.addEventListener("DOMContentLoaded", function () {
  const container = document.getElementById("image-row");
  const prevBtn = document.getElementById("prev-btn");
  const nextBtn = document.getElementById("next-btn");

  const imgs = container?.querySelectorAll("img");
  const scrollAmount = 350;
  if (!imgs) return;

  let imagesLoaded = 0;
  imgs.forEach((img) => {
    if (img.complete) {
      imagesLoaded++;
    } else {
      img.addEventListener("load", () => {
        imagesLoaded++;
        if (imagesLoaded === imgs.length) updateButtons();
      });
    }
  });

  if (imagesLoaded === imgs.length) updateButtons();

  prevBtn.addEventListener("click", () => {
    container.scrollBy({ left: -scrollAmount, behavior: "smooth" });
  });

  nextBtn.addEventListener("click", () => {
    container.scrollBy({ left: scrollAmount, behavior: "smooth" });
  });

  container.addEventListener("scroll", updateButtons);

  function updateButtons() {
    const maxScrollLeft = container.scrollWidth - container.clientWidth;

    prevBtn.disabled = container.scrollLeft <= 0;
    nextBtn.disabled = container.scrollLeft >= maxScrollLeft - 1;
  }
});
