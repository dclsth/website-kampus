document.addEventListener("DOMContentLoaded", function() {
    const currentUrl = window.location.pathname.split("/").pop();
    const sidebarLinks = document.querySelectorAll("aside nav a");

    sidebarLinks.forEach(link => {
        if (link.getAttribute("href") === currentUrl) {
            link.style.background = "#eef2ff";
            link.style.color = "#4f46e5";
        }
    });
});