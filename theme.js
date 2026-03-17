(function () {
    var storageKey = "hr_theme";
    var body = document.body;
    var button = document.getElementById("theme-toggle");

    if (!button || !body) {
        return;
    }

    function applyTheme(theme) {
        var isLight = theme === "light";
        body.classList.toggle("light-mode", isLight);
        button.setAttribute("aria-pressed", isLight ? "true" : "false");
        button.classList.toggle("is-light", isLight);
    }

    var saved = localStorage.getItem(storageKey);
    applyTheme(saved === "dark" ? "dark" : "light");

    button.addEventListener("click", function () {
        var nextTheme = body.classList.contains("light-mode") ? "dark" : "light";
        localStorage.setItem(storageKey, nextTheme);
        applyTheme(nextTheme);
    });
})();
