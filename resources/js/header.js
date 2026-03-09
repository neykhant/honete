document.addEventListener("DOMContentLoaded", function (e) {
  const menuItems = document.querySelectorAll(".menu > li:nth-child(3) ");
  const menuItemsMobile = document.querySelector(
    ".menu-mobile > li:nth-child(3)",
  );

   const menuItemsMobileAtag = document.querySelector(
    ".menu-mobile > li:nth-child(3) a",
  );

  if (!menuItems) return;
  if (!menuItemsMobile) return;

  menuItems.forEach((li) => {
    const submenu = li.querySelector(".sub-menu");
    li.addEventListener("mouseenter", () => {
      submenu.classList.add("show"); // hide submenu
    });
    li.addEventListener("mouseleave", () => {
      submenu.classList.remove("show"); // hide submenu
    });
  });

  if (menuItemsMobile) {
    const submenu = menuItemsMobile.querySelector(".sub-menu");
    menuItemsMobile.addEventListener("click", () => {
      console.log("get");
    menuItemsMobileAtag.classList.toggle("show");
      if (submenu) {
        submenu.classList.toggle("show");
      }
    });
  }

  const headerFixedBar = document.querySelector(".header-fixed-bar");
  const menuTogglerWrapper = document.querySelector(".humbager-icons-toggele");
  const menuTogglerWrapperClose = document.querySelector(".header-fixed-close");

  if (menuTogglerWrapper) {
    menuTogglerWrapper.addEventListener("click", function () {
      headerFixedBar.classList.add("active");
      document.body.style.overflow = "hidden";
    });
  }

  if (menuTogglerWrapperClose) {
    menuTogglerWrapperClose.addEventListener("click", function () {
      headerFixedBar.classList.remove("active");
      document.body.style.overflow = "";
    });
  }
});
