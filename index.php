<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokemon Cards collector</title>
    <link rel="stylesheet" href="style.css">
</head>



<body>
    <header class="bandeau-header">
        <div class="header-content">
            <h1>Pokemon Cards collector</h1>
            <nav class="header-nav">
                <a href="index.php" class="nav-link active">Accueil</a>
                <a href="collection.php" class="nav-link">Ma collection (<span id="collection-count">0</span>)</a>
            </nav>
        </div>
    </header>

    <section>
        <div class ="box">
           <h1>
            Bienvenue sur PokeFinder !
        </h1>
        <p>
            retrouvez tout vos pokémons préférés en cartes collectionner ! Cliquez sur une carte pour la révéler et découvrir les détails de votre pokémon !
        </p>
        <div class="generation-selector">
            <label for="gen-select">Sélectionnez une génération :</label>
            <select id="gen-select">
                <option value="1">Gen 1 (Kanto)</option>
                <option value="2">Gen 2 (Johto)</option>
                <option value="3">Gen 3 (Hoenn)</option>
                <option value="4">Gen 4 (Sinnoh)</option>
                <option value="5">Gen 5 (Unova)</option>
                <option value="6">Gen 6 (Kalos)</option>
                <option value="7">Gen 7 (Alola)</option>
                <option value="8">Gen 8 (Galar)</option>
                <option value="9">Gen 9 (Paldea)</option>
            </select>
        </div>
        </div>
    </section>


    <div id="cards-container">
        <?php
        $generations = [
            1 => 151,
            2 => 251,
            3 => 386,
            4 => 493,
            5 => 649,
            6 => 721,
            7 => 809,
            8 => 905,
            9 => 1025
        ];
        
        $gen = isset($_GET['gen']) ? intval($_GET['gen']) : 1;
        $gen = max(1, min(9, $gen));
        $limit = $generations[$gen];

        // File-based cache configuration
        $cacheDir = __DIR__ . '/cache/pokemon';
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }
        $cacheTtl = 24 * 60 * 60; // 24 hours

        for ($i = 1; $i <= $limit; $i++) {
            $url = "https://pokeapi.co/api/v2/pokemon/$i";

            $cacheFile = $cacheDir . "/pokemon-$i.json";
            $json = null;

            // Use cache when recent
            if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTtl)) {
                $json = @file_get_contents($cacheFile);
            } else {
                // Try fetch from API
                $json = @file_get_contents($url);
                if ($json !== false) {
                    // save atomically
                    @file_put_contents($cacheFile . '.tmp', $json);
                    @rename($cacheFile . '.tmp', $cacheFile);
                } else {
                    // fallback to stale cache if available
                    if (file_exists($cacheFile)) {
                        $json = @file_get_contents($cacheFile);
                    }
                }
            }

            $data = $json ? json_decode($json, true) : null;

            if (!$data) continue;

            echo "<div class='card' data-pokemon-id='$i'>";

            echo "<button class='favorite-btn'>☆</button>";

            echo "<img src='".$data['sprites']['front_default']."'>";
            echo "<h2>".ucfirst($data['name'])."</h2>";

            echo "<div class='stats'>";
            foreach ($data['stats'] as $stat) {
                echo "<p><strong>".$stat['stat']['name']."</strong> : ".$stat['base_stat']."</p>";
            }
            echo "<button class='collection-btn'>+ Ajouter à ma collection</button>";
            echo "</div>";

            echo "</div>";
        }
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

    function saveCollection(collection) {
        localStorage.setItem('pokemonCollection', JSON.stringify(collection));
        updateCollectionCount();
    }

    function updateCollectionCount() {
        const collection = loadCollection();
        const countElement = document.getElementById('collection-count');
        if (countElement) {
            countElement.textContent = collection.length;
        }
    }

    function initializeCards() {
        const cards = document.querySelectorAll('.card');
        const collection = loadCollection();

        cards.forEach(card => {
            const pokemonId = card.getAttribute('data-pokemon-id');
            const isInCollection = collection.includes(parseInt(pokemonId));
            const collectionBtn = card.querySelector('.collection-btn');

            if (isInCollection && collectionBtn) {
                collectionBtn.classList.add('in-collection');
                collectionBtn.textContent = '✓ Dans ma collection';
            }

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
                        favBtn.innerHTML = "★";
                        document.getElementById('cards-container').prepend(card);
                    } else {
                        favBtn.innerHTML = "☆";
                    }
                });
            }

            if (collectionBtn) {
                collectionBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const pokemonId = parseInt(card.getAttribute('data-pokemon-id'));
                    let collection = loadCollection();

                    if (collection.includes(pokemonId)) {
                        collection = collection.filter(id => id !== pokemonId);
                        collectionBtn.classList.remove('in-collection');
                        collectionBtn.textContent = '+ Ajouter à ma collection';
                    } else {
                        collection.push(pokemonId);
                        collectionBtn.classList.add('in-collection');
                        collectionBtn.textContent = '✓ Dans ma collection';
                    }

                    saveCollection(collection);
                });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCollectionCount();
        initializeCards();
        
        const genSelect = document.getElementById('gen-select');
        genSelect.addEventListener('change', (e) => {
            const gen = e.target.value;
            window.location.href = '?gen=' + gen;
        });
    });
    </script>

</body>
</html>

