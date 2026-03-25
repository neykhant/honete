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
    console.log("sdfsdf")
      headerFixedBar.classList.add("active");
      menuTogglerWrapper.classList.add("hidden");
      menuTogglerWrapperClose.classList.remove("hidden")
      document.body.style.overflow = "hidden";
    });
  }

  if (menuTogglerWrapperClose) {
    menuTogglerWrapperClose.addEventListener("click", function () {
      headerFixedBar.classList.remove("active");
      menuTogglerWrapper.classList.remove("hidden");
      menuTogglerWrapperClose.classList.add("hidden")
      document.body.style.overflow = "";
    });
  }

  //calculate for header height dynamic
  function setHeaderHeight() {
    const header = document.getElementById("site-header");
    if (header) {
      document.documentElement.style.setProperty(
        "--header-height",
        `${header.offsetHeight - 3}px`,
      );
    }
  }

  window.addEventListener("load", setHeaderHeight);
  window.addEventListener("resize", setHeaderHeight);

  //for dropdown search
  const searchIcons = document.querySelector(".search-icons-header");
  const crossBtn = document.querySelector(".cross-btn-header");
  const searchDropdown = document.querySelector(".search-dropdown");
 const searchMobile = document.querySelector(".search-icons-header-mobile");
 if(searchMobile){
   searchMobile.addEventListener("click", function () {
     console.log("asdf34534345345", searchMobile);
     if (crossBtn.classList.contains("hidden")) {
         searchIcons.classList.toggle("hidden");
         crossBtn.classList.toggle("hidden");
 
         searchDropdown.classList.remove("translate-y-[-300px]");
         searchDropdown.classList.add("translate-y-0");
       }
   });
 }

  
  if (searchIcons || crossBtn) {
    searchIcons.addEventListener("click", function () {
      if (crossBtn.classList.contains("hidden")) {
        searchIcons.classList.toggle("hidden");
        crossBtn.classList.toggle("hidden");

        searchDropdown.classList.remove("translate-y-[-300px]");
        searchDropdown.classList.add("translate-y-0");
      }
    });
  }

  if (crossBtn || searchIcons) {
    crossBtn.addEventListener("click", function () {
      if (!crossBtn.classList.contains("hidden")) {
        searchIcons.classList.toggle("hidden");
        crossBtn.classList.toggle("hidden");

        searchDropdown.classList.add("translate-y-[-300px]");
        searchDropdown.classList.remove("translate-y-0");
      }
    });
  }
});
