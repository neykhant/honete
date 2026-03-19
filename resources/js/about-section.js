document.addEventListener("DOMContentLoaded", function () {
  const counters = document.querySelectorAll(".count-number");
  const speed = 200;
  const animate = (counter) => {
    const target = +counter.getAttribute("data-target") || 0;
    const count = +counter.innerText;
    const increment = target / speed;
    if (count < target) {
      counter.innerText = Math.ceil(count + increment);
      setTimeout(() => animate(counter), 20);
    } else {
      counter.innerText = target;
    }
  };

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animate(entry.target);
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 },
  );
  counters.forEach((counter) => {
    counter.innerText = 0; //reset start value
    observer.observe(counter);
  });
});
