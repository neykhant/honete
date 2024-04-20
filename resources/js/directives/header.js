// Insert x-header to the header to get the height of the header in Alpine store and set it as a CSS variable

document.addEventListener('alpine:init', () => {
  Alpine.store('header', {
    height: 0,
    setHeight(height) {
      this.height = height;
    },
  })

  Alpine.directive('header', (el) => {
    const header = el;

    const observer = new ResizeObserver((entries) => {
        // Handle resize event
        const entry = entries[0];
        let height = entry.contentRect.height;
    
        document.documentElement.style.setProperty(
          "--header-height",
          `${height}px`
        );

        Alpine.store('header').setHeight(height);
    }); 
    
    observer.observe(header); 
  })
});
