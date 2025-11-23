function toggleMenu() {
    const menu = document.querySelector('.menu-items');
    menu.classList.toggle('show');
}

document.addEventListener("DOMContentLoaded", function() {
    const menuItems = document.querySelectorAll(".menu-item a");
    const currentURL = window.location.href;

    menuItems.forEach(item => {
        if (item.href === currentURL) {
            item.parentElement.classList.add("active");
        }
    });
});
 