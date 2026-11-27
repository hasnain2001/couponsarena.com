document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.getElementById("navbar");
    const mobileMenu = document.getElementById("mobileMenu");
    const mobileToggle = document.getElementById("mobileToggle");
    const closeMobileMenu = document.getElementById("closeMobileMenu");
    const mobileLangBtn = document.getElementById("mobileLangBtn");
    const mobileLangMenu = document.getElementById("mobileLangMenu");

    // ----- Mobile menu -----
    function setMenu(open) {
        mobileMenu.classList.toggle("active", open);
        document.body.classList.toggle("no-scroll", open);
    }
    if (mobileToggle) mobileToggle.addEventListener("click", (e) => { e.stopPropagation(); setMenu(true); });
    if (closeMobileMenu) closeMobileMenu.addEventListener("click", () => setMenu(false));

    // ----- Mobile language dropdown -----
    if (mobileLangBtn) {
        mobileLangBtn.addEventListener("click", function (e) {
            if (!mobileLangMenu.contains(e.target)) mobileLangMenu.classList.toggle("show");
        });
    }

    // ----- Close on outside click / Escape -----
    document.addEventListener("click", function (e) {
        if (mobileMenu && mobileMenu.classList.contains("active") &&
            !mobileMenu.contains(e.target) &&
            !(mobileToggle && mobileToggle.contains(e.target))) {
            setMenu(false);
        }
        if (mobileLangMenu && mobileLangMenu.classList.contains("show") &&
            !mobileLangBtn.contains(e.target)) {
            mobileLangMenu.classList.remove("show");
        }
    });
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            setMenu(false);
            if (mobileLangMenu) mobileLangMenu.classList.remove("show");
        }
    });

    // ----- Shrink + hide on scroll -----
    let lastY = window.scrollY;
    let ticking = false;
    window.addEventListener("scroll", function () {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(function () {
            const y = window.scrollY;
            navbar.classList.toggle("scrolled", y > 20);

            const searchFocused = navbar.contains(document.activeElement) &&
                                  document.activeElement.tagName === "INPUT";
            if (y > lastY && y > 120 && !searchFocused) navbar.classList.add("nav-hidden");
            else navbar.classList.remove("nav-hidden");

            lastY = y;
            ticking = false;
        });
    }, { passive: true });
});

// ----- Search autocomplete (works for every input.js-search, no duplicate ids) -----
$(document).ready(function () {
    if (!$.fn.autocomplete) return;

    $(".js-search").each(function () {
        const $input = $(this);
        const url = $input.data("autocomplete");
        if (!url) return;

        $input.autocomplete({
            minLength: 1,
            source: function (request, response) {
                $.ajax({
                    url: url,
                    dataType: "json",
                    data: { query: request.term },
                    success: function (data) { response(data.stores); }
                });
            }
        });
    });
});