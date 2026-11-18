// Lets the user change the three main colors (--board, --back, --accent).
// Choices are saved in the browser (localStorage) so they survive a refresh.

const DEFAULT_THEME = {
    "--board": "#a67acc",
    "--back": "#cbace6",
    "--accent": "#714399"
};

const root = document.documentElement;

function loadTheme() {
    try {
        return JSON.parse(localStorage.getItem("boredboardTheme")) || {};
    } catch (e) {
        return {};
    }
}

// apply saved colors right away so the page doesn't flash the defaults
const theme = loadTheme();
for (const name in theme) {
    root.style.setProperty(name, theme[name]);
}

// once the page exists, hook up the color pickers
document.addEventListener("DOMContentLoaded", function () {
    const pickers = document.querySelectorAll("input[data-var]");

    pickers.forEach(function (picker) {
        const name = picker.dataset.var;
        picker.value = theme[name] || DEFAULT_THEME[name];

        picker.addEventListener("input", function () {
            root.style.setProperty(name, picker.value);
            theme[name] = picker.value;
            localStorage.setItem("boredboardTheme", JSON.stringify(theme));
        });
    });

    document.getElementById("theme-reset").addEventListener("click", function () {
        localStorage.removeItem("boredboardTheme");
        pickers.forEach(function (picker) {
            const name = picker.dataset.var;
            root.style.removeProperty(name);
            picker.value = DEFAULT_THEME[name];
            delete theme[name];
        });
    });
});
