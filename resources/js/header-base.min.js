document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector("#header");
    
    const observer = new ResizeObserver((entries) => {
        // Handle resize event
        const entry = entries[0];
        let height = entry.contentRect.height;
    
        document.documentElement.style.setProperty(
          "--header-height",
          `${height}px`
        );
    });
    
    observer.observe(header);    
})