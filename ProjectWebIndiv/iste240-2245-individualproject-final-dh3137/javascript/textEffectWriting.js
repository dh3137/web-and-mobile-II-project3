document.addEventListener('DOMContentLoaded', () => {
    const destination = document.getElementById('effect');
    if (!destination) return;
    const text = "Venice: Italy's Timeless Beauty";
    let i = 0;

    (function typeChar() {
        if (i < text.length) {
            destination.textContent += text[i++];
            setTimeout(typeChar, 150);
        }
    })();
});