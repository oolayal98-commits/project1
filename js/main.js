function toggleMenu() {
    document.getElementById("sidebar").classList.toggle("open");
}
// شاشة التحميل
window.onload = function() {
    setTimeout(() => {
        document.getElementById("loader").style.opacity = "0";
        setTimeout(() => {
            document.getElementById("loader").style.display = "none";
        }, 500);
    }, 1500);
};

// القائمة الجانبية
function toggleMenu() {
    document.getElementById("sidebar").classList.toggle("open");
}
