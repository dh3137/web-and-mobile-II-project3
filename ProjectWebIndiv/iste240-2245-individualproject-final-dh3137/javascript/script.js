/*
@ASSESSME.USERID: dh3137
@ASSESSME.AUTHOR: Danis Harmandic
@ASSESSME.DESCRIPTION: Individual Project
@ASSESSME.ANALYZE: YES
*/
// JavaScript for the navigation menu
let dropdown = document.querySelectorAll('.drop');

for (var i = 0; i < dropdown.length; i++) {
    dropdown[i].addEventListener('click', function (event) {
        event.stopPropagation();
        this.classList.toggle('active');
    });
}

window.addEventListener('click', function () {
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].classList.remove('active');
    }
});

//Image effects
let zoom = document.querySelectorAll('.zoom');
zoom.forEach(image => {
    image.addEventListener('mouseover', () => {
        image.style.transform = 'scale(1.075)';
    })
    image.addEventListener('mouseout', () => {
        image.style.transform = 'scale(1)';
    });
});

//Navigation for mobile
let menuTog = document.querySelector('.toggle');
let nav = document.querySelector('.navigation');
menuTog.addEventListener('click', function () {
    nav.classList.toggle('show');
});


function formValidate() {
    var form = document.forms('commentForm');
    var name = form.name.value.trim();
    var comment = form.comment.value.trim();

    if (name === '' || comment === '') {
        alert("You must fill both name and comment!");
        return false;
    }

    return true;
}

(function () {
    let tips = [
        "Visit St. Mark's Square at dawn to beat the crowds.",
        "Walk the backstreets—Venice is best explored on foot.",
        "Buy a Venezia Unica pass for unlimited vaporetto rides.",
        "Cross the Grand Canal on a traghetto for €2.",
        "Explore Cannaregio's Jewish Ghetto for authentic vibes.",
        "Skip San Marco's tower—climb San Giorgio Maggiore instead.",
        "See the Rialto fish market before 8 AM for fresh catch.",
        "Day-trip to Murano for glassblowing and Burano for lace.",
        "Sip cicchetti at a local bacaro away from tourist spots.",
        "Find peace in the hidden Royal Gardens behind San Marco."
    ];

    let tipText = document.getElementById('tip-text');
    let tipButton = document.getElementById('tip');

    function randomTip() {
        let random = Math.floor(Math.random() * tips.length);
        tipText.style.opacity = 0;

        setTimeout(() => {
            tipText.textContent = tips[random];
            tipText.style.opacity = 1;
        }, 1000);
    }

    document.addEventListener('DOMContentLoaded', randomTip);
    tipButton.addEventListener('click', randomTip);
    setInterval(randomTip, 7000);
})();