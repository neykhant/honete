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
      console.log("sdfsdf");
      headerFixedBar.classList.add("active");
      menuTogglerWrapper.classList.add("hidden");
      menuTogglerWrapperClose.classList.remove("hidden");
      document.body.style.overflow = "hidden";
    });
  }

  if (menuTogglerWrapperClose) {
    menuTogglerWrapperClose.addEventListener("click", function () {
      headerFixedBar.classList.remove("active");
      menuTogglerWrapper.classList.remove("hidden");
      menuTogglerWrapperClose.classList.add("hidden");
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
  if (searchMobile) {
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

document.addEventListener("DOMContentLoaded", function () {
  const isHome =
    window.location.pathname === "/" ||
    document.body.classList.contains("home") ||
    document.body.classList.contains("front-page");

  if (!isHome) return; // only run on homepage

  const links = document.querySelectorAll("#menu-primary-menu a");
  const baseUrl = window.location.origin;

  links.forEach((link) => {
    const type = link.dataset.type;
    const url = new URL(link.href);
    const slug = url.pathname.replace(/^\/|\/$/g, ""); // remove /
    console.log("slug", slug);
    // assume "real pages" are not anchors
    // const isPageLink = !link.href.includes("#") && slug !== "";
    // console.log("yyy", isPageLink);
    // console.log("eeee", !link.href.includes("#"));
    // console.log("ttttt", slug !== "");
    // link.href = isPageLink ? `${window.location.origin}/${slug}` : `#${slug}`;

    // if (slug) {
    //   if (slug === "watch"|| slug === "jewellery") {
    //     link.href = `${window.location.origin}/${slug}`;
    //     return;

    //   } else {
    //     link.href = `#${slug}`;
    //     return;

    //   }
    // }
    // console.log("eeee", link.dataset.type);
    // REAL PAGE (dynamic from attribute)
    console.log("sdfsdf", slug.includes("watch"));

    // SECTION LINKS
    // console.log("sdfsdf2323232", slug.includes("watch"));
    // if (slug.includes("watches") || slug.includes("jewellery")) {
    //   link.href = `${baseUrl}/${slug}`;
    //   return;
    // }
    // link.href = `#${slug}`;
    if (isHome) {
      if (slug) {
        if (slug.includes("watc") || slug.includes("jew")) {
          link.href = `${window.location.origin}/${slug}`;
          return;
        } else {
          link.href = `#${slug}`;
          return;
        }
      }
    } else {
      link.href = `${baseUrl}/#${slug}`;
    }
  });
});

function smoothScrollTo(targetY, duration = 600) {
  const startY = window.pageYOffset;
  const distance = targetY - startY;
  let startTime = null;

  function easeInOutQuad(t) {
    return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
  }

  function animation(currentTime) {
    if (!startTime) startTime = currentTime;

    const time = currentTime - startTime;
    const progress = Math.min(time / duration, 1);
    const eased = easeInOutQuad(progress);

    window.scrollTo(0, startY + distance * eased);

    if (time < duration) {
      requestAnimationFrame(animation);
    }
  }

  requestAnimationFrame(animation);
}

document.addEventListener("DOMContentLoaded", function () {
  const links = document.querySelectorAll('a[href^="#"]');

  links.forEach((link) => {
    link.addEventListener("click", function (e) {
      const targetId = this.getAttribute("href");
      const target = document.querySelector(targetId);

      if (!target) return;

      e.preventDefault();

      const headerOffset =
        parseInt(
          getComputedStyle(document.documentElement).getPropertyValue(
            "--header-height",
          ),
        ) || 0;

      const y =
        target.getBoundingClientRect().top + window.pageYOffset - headerOffset;

      smoothScrollTo(y, 700);
    });
  });
});

