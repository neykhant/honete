document.addEventListener("DOMContentLoaded", function () {
  function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    document.cookie = `${name}=${value}; expires=${date.toUTCString()}; path=/`;
  }

  function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(";").shift();
  }
  const cookie_accept_btn = document.querySelector(".cookie-accept-btn");
  const cookie_popup = document.querySelector(".cookie-popup");
  if (cookie_accept_btn) {
    cookie_accept_btn.addEventListener("click", function () {
      cookie_popup?.classList?.add("hidden");
      setCookie("accepted_cookies", "true", 10);
    });
  }
  const hasCookie = getCookie("accepted_cookies");
  if (hasCookie) {
    cookie_popup?.classList?.add("hidden");
  } else {
    cookie_popup?.classList?.remove("hidden");
  }
//   const wechat_btn = document.querySelector(".wechat-button");
//   const wechat_popup = document.querySelector(".wechat-qr-popup");
//   const wechat_popup_close_btn = document.querySelector(
//     ".wechat-qr-popup .close-btn",
//   );
//   if (wechat_btn) {
//     wechat_btn.addEventListener("click", function () {
//       if (wechat_popup) {
//         wechat_popup.classList.add("active");
//       }
//     });
//   }
//   if (wechat_popup_close_btn) {
//     wechat_popup_close_btn.addEventListener("click", function () {
//       wechat_popup.classList.remove("active");
//     });
//   }
//   const backToTopButton = document.querySelector(".back-to-top");
//   backToTopButton.addEventListener("click", () => {
//     window.scrollTo({
//       top: 0,
//       behavior: "smooth",
//     });
//   });
});
