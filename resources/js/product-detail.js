document.addEventListener("DOMContentLoaded", function () {
  const accordions = document.querySelectorAll(
    ".accordion-item-product-detail",
  );

  function resetAll() {
    accordions.forEach((otherItem) => {
      const otherTitle = otherItem.querySelector(".title-1");
      const otherContent = otherItem.querySelector(".content");
      const otherPlus = otherItem.querySelector(".icon-plus");
      const otherMinus = otherItem.querySelector(".icon-minus");

      otherContent.style.maxHeight = null;
      otherContent.classList.remove("mt-5");

      otherTitle.classList.add("bg-light-grey", "text-black");
      otherTitle.classList.remove("bg-light-orange", "text-primary-orange");

      otherPlus.classList.remove("hidden");
      otherMinus.classList.add("hidden");
    });
  }

  function openAccordion(item) {
    const title = item.querySelector(".title-1");
    const content = item.querySelector(".content");
    const plus = item.querySelector(".icon-plus");
    const minus = item.querySelector(".icon-minus");
    content.style.maxHeight = content.scrollHeight + "px";
    title.classList.remove("bg-light-grey");
    title.classList.add("bg-light-orange", "text-primary-orange");
    content.classList.add("mt-5");
    plus.classList.add("hidden");
    minus.classList.remove("hidden");
  }

  accordions.forEach((item, index) => {
    const title = item.querySelector(".title-1");
    const content = item.querySelector(".content");
    const plus = item.querySelector(".icon-plus");
    const minus = item.querySelector(".icon-minus");

    // ✅ first open by default
    if (index === 0) {
      //   openAccordion(item);
      content.style.maxHeight = null;
      // icon state
      plus.classList.remove("hidden");
      minus.classList.add("hidden");
    } else {
      content.style.maxHeight = null;
      // icon state
      plus.classList.remove("hidden");
      minus.classList.add("hidden");
    }
    title.addEventListener("click", () => {
      // 🔴 CLOSE ALL ACCORDIONS FIRST
      if (content.style.maxHeight) {
        resetAll();
        content.style.maxHeight = null;
      } else {
        resetAll();
        // 🟢 OPEN CLICKED ACCORDION
        openAccordion(item);
      }
    });
  });
});

// document.addEventListener("DOMContentLoaded", function () {
//   var swiper = new Swiper(".mySwipers", {
//     spaceBetween: 30,
//     autoplay: {
//       delay: 3000, // 3 seconds
//       disableOnInteraction: false,
//     },
//     loop: true,
//     pagination: {
//       el: ".swiper-pagination",
//       clickable: true,
//     },
//   });
// });

document.addEventListener("DOMContentLoaded", function () {
  var swiper = new Swiper(".mySwiper-detail", {
    spaceBetween: 10,
    slidesPerView: 4,
    freeMode: true,
    watchSlidesProgress: true,
  });
  var swiper2 = new Swiper(".mySwiper2", {
    spaceBetween: 10,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    thumbs: {
      swiper: swiper,
    },
  });
});
