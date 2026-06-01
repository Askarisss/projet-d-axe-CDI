const cards = document.querySelectorAll('.card');

cards.forEach(card => {
    // Agrandir / réduire
    card.addEventListener('click', function(e) {
        if (e.target.classList.contains('favorite-btn')) {
            return;
        }

        card.classList.toggle('revealed');
    });

    // Favori
    const favBtn = card.querySelector('.favorite-btn');

    if (favBtn) {
        favBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            card.classList.toggle('favorite');

            const container = document.getElementById('cards-container');
            if (container && card.classList.contains('favorite')) {
                container.prepend(card);
            }
        });
    }
});