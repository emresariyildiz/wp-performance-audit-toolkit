(function () {
    const badges = document.querySelectorAll('.wpat-badge');

    badges.forEach((badge) => {
        if (badge.textContent.trim() === 'warning') {
            badge.style.background = '#fcf9e8';
            badge.style.borderColor = '#e6d783';
        }
    });
}());
