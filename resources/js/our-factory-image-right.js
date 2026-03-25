// document.addEventListener("DOMContentLoaded", function () {
//   document.querySelectorAll(".accordion-item-right").forEach((item, index) => {
//     const title = item.querySelector(".title-1-right");
//     const content = item.querySelector(".content-right");
//     const plus = item.querySelector(".icon-plus");
//     const minus = item.querySelector(".icon-minus");

//     // ✅ open first accordion by default
//     if (index === 0) {
//       content.style.maxHeight = content.scrollHeight + "px";
//       title.classList.add("bg-light-orange");
//       title.classList.add("text-primary-orange");
//       title.classList.remove("bg-light-grey");
//       content.classList.add("mt-5");

//       plus.classList.add("hidden");
//       minus.classList.remove("hidden");
//     } else {
//       content.style.maxHeight = null;
//       // icon state
//       plus.classList.remove("hidden");
//       minus.classList.add("hidden");
//     }

//     title.addEventListener("click", () => {
//       if (content.style.maxHeight) {
//         content.style.maxHeight = null;
//         content.classList.remove("mt-5");

//         title.classList.add("bg-light-grey");

//         title.classList.add("text-black");
//         title.classList.remove("text-primary-orange");

//         title.classList.remove("bg-light-orange");

//         plus.classList.remove("hidden");
//         minus.classList.add("hidden");
//       } else {
//         content.style.maxHeight = content.scrollHeight + "px";
//         content.classList.add("mt-5");
//         // content.classList.remove("mt-0");
//         title.classList.remove("text-black");
//         title.classList.add("text-primary-orange");

//         title.classList.add("bg-light-orange");
//         title.classList.remove("bg-light-grey");

//         plus.classList.add("hidden");
//         minus.classList.remove("hidden");
//       }
//     });
//   });
// });


// document.addEventListener("DOMContentLoaded", function () {

//   const accordions = document.querySelectorAll(".accordion-item-right");

//   accordions.forEach((item, index) => {

//     const title = item.querySelector(".title-1-right");
//     const content = item.querySelector(".content-right");
//     const plus = item.querySelector(".icon-plus");
//     const minus = item.querySelector(".icon-minus");

//     // ✅ first open by default
//     if (index === 0) {
//       content.style.maxHeight = content.scrollHeight + "px";
//       title.classList.add("bg-light-orange","text-primary-orange");
//       title.classList.remove("bg-light-grey");
//       content.classList.add("mt-5");

//       plus.classList.add("hidden");
//       minus.classList.remove("hidden");
//     } else {
//       content.style.maxHeight = null;
//       // icon state
//       plus.classList.remove("hidden");
//       minus.classList.add("hidden");
//     }

//     title.addEventListener("click", () => {

//       // 🔴 CLOSE ALL ACCORDIONS FIRST
//       accordions.forEach((otherItem) => {

//         const otherTitle = otherItem.querySelector(".title-1-right");
//         const otherContent = otherItem.querySelector(".content-right");
//         const otherPlus = otherItem.querySelector(".icon-plus");
//         const otherMinus = otherItem.querySelector(".icon-minus");

//         otherContent.style.maxHeight = null;
//         otherContent.classList.remove("mt-5");

//         otherTitle.classList.add("bg-light-grey","text-black");
//         otherTitle.classList.remove("bg-light-orange","text-primary-orange");

//         otherPlus.classList.remove("hidden");
//         otherMinus.classList.add("hidden");

//       });

//       // 🟢 OPEN CLICKED ACCORDION
//       content.style.maxHeight = content.scrollHeight + "px";
//       content.classList.add("mt-5");

//       title.classList.remove("bg-light-grey","text-black");
//       title.classList.add("bg-light-orange","text-primary-orange");

//       plus.classList.add("hidden");
//       minus.classList.remove("hidden");

//     });

//   });

// });


document.addEventListener("DOMContentLoaded", function () {
  const accordions = document.querySelectorAll(".accordion-item-right");

  function resetAll() {
    accordions.forEach((otherItem) => {
      const otherTitle = otherItem.querySelector(".title-1-right");
      const otherContent = otherItem.querySelector(".content-right");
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
    const title = item.querySelector(".title-1-right");
    const content = item.querySelector(".content-right");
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
    const title = item.querySelector(".title-1-right");
    const content = item.querySelector(".content-right");
    const plus = item.querySelector(".icon-plus");
    const minus = item.querySelector(".icon-minus");

    // ✅ first open by default
    if (index === 0) {
      openAccordion(item);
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


document.addEventListener("DOMContentLoaded", function () {
  var swiper = new Swiper(".mySwipers", {
    spaceBetween: 30,
    autoplay: {
      delay: 3000, // 3 seconds
      disableOnInteraction: false,
    },
    loop: false,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });
});
