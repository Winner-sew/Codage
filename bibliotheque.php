<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>📚 Bibliothèque Génomique</h2>

    <div class="library">

        <div class="gene-card">
            <h3>🧪 Gène Fluorescent</h3>
            <p class="sequence">ATGCGTAAATGC</p>
            <button onclick="loadSequence('ATGCGTAAATGC')">Charger</button>
            <button onclick="favoriteSequence('ATGCGTAAATGC')">⭐ Favori</button>
        </div>

        <div class="gene-card">
            <h3>💊 Résistance Antibiotique</h3>
            <p class="sequence">GGCATGCTTACG</p>
            <button onclick="loadSequence('GGCATGCTTACG')">Charger</button>
            <button onclick="favoriteSequence('GGCATGCTTACG')">⭐ Favori</button>
        </div>

        <div class="gene-card">
            <h3>🌿 Croissance Accélérée</h3>
            <p class="sequence">TTGACCGGATCA</p>
            <button onclick="loadSequence('TTGACCGGATCA')">Charger</button>
            <button onclick="favoriteSequence('TTGACCGGATCA')">⭐ Favori</button>
        </div>

    </div>

    <h3>⭐ Séquences Favorites</h3>
    <ul id="favoritesList"></ul>

</div>

<?php include 'includes/footer.php'; ?>