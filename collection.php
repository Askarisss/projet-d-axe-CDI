<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma collection - Pokemon Cards collector</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="bandeau-header">
        <div class="header-content">
            <h1>Pokemon Cards collector</h1>
            <nav class="header-nav">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="collection.php" class="nav-link active">Ma collection (<span id="collection-count">0</span>)</a>
            </nav>
        </div>
    </header>

    <section>
        <div class="box">
            <h1>Ma collection Pokémon</h1>
            <p id="collection-info">Vous n'avez aucune carte dans votre collection.</p>
        </div>
    </section>

    <div id="cards-container">
        <?php
        // Simulating collection loading from localStorage via JavaScript
        // The cards will be loaded dynamically via JavaScript
        ?>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <h3>Contactez-moi</h3>
            <p><strong>Email :</strong> <a href="mailto:gautier.gagneux@gmail.com">gautier.gagneux@gmail.com</a></p>
            <p><strong>Instagram :</strong> <a href="https://instagram.com/gautier_gagneux" target="_blank">@gautier_gagneux</a></p>
        </div>
    </footer>

    <script>
    function loadCollection() {
        const stored = localStorage.getItem('pokemonCollection');
        return stored ? JSON.parse(stored) : [];
    }

    function updateCollectionCount() {
        const collection = loadCollection();
        const countElement = document.getElementById('collection-count');
        if (countElement) {
            countElement.textContent = collection.length;
        }
    }

    async function displayCollection() {
        const collection = loadCollection();
        const container = document.getElementById('cards-container');
        const infoElement = document.getElementById('collection-info');

        if (collection.length === 0) {
            container.style.display = 'none';
            infoElement.textContent = 'Vous n\'avez aucune carte dans votre collection. Allez en collecter !';
            return;
        }

        infoElement.textContent = 'Vous avez ' + collection.length + ' carte(s) dans votre collection.';
        container.innerHTML = '';

        for (const pokemonId of collection) {
            try {
                const response = await fetch(`https://pokeapi.co/api/v2/pokemon/${pokemonId}`);
                const data = await response.json();

                const card = document.createElement('div');
                card.className = 'card';
                card.setAttribute('data-pokemon-id', pokemonId);

                card.innerHTML = `
                    <button class="favorite-btn">☆</button>
                    <img src="${data.sprites.front_default}" alt="${data.name}">
                    <h2>${data.name.charAt(0).toUpperCase() + data.name.slice(1)}</h2>
                    <div class="stats">
                        ${data.stats.map(stat => `<p><strong>${stat.stat.name}</strong> : ${stat.base_stat}</p>`).join('')}
                        <button class="collection-btn in-collection">✓ Dans ma collection</button>
                    </div>
                `;

                container.appendChild(card);

                // Add event listeners
                card.addEventListener('click', (e) => {
                    if (e.target.closest('.favorite-btn') || e.target.closest('.collection-btn')) {
                        return;
                    }
                    card.classList.toggle('revealed');
                });

                const favBtn = card.querySelector('.favorite-btn');
                if (favBtn) {
                    favBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        card.classList.toggle('favorite');

                        if (card.classList.contains('favorite')) {
                            favBtn.innerHTML = '★';
                            container.prepend(card);
                        } else {
                            favBtn.innerHTML = '☆';
                        }
                    });
                }

                const collectionBtn = card.querySelector('.collection-btn');
                if (collectionBtn) {
                    collectionBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        let updatedCollection = loadCollection();
                        updatedCollection = updatedCollection.filter(id => id !== pokemonId);
                        localStorage.setItem('pokemonCollection', JSON.stringify(updatedCollection));
                        card.remove();
                        updateCollectionCount();
                        
                        if (updatedCollection.length === 0) {
                            displayCollection();
                        } else {
                            document.getElementById('collection-info').textContent = 'Vous avez ' + updatedCollection.length + ' carte(s) dans votre collection.';
                        }
                    });
                }
            } catch (error) {
                console.error('Erreur lors du chargement du pokémon:', error);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCollectionCount();
        displayCollection();
    });
    </script>

</body>
</html>
