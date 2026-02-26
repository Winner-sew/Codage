// Version simplifiée pour tester
document.addEventListener('DOMContentLoaded', function() {
    console.log("✅ app.js chargé !");
    
    // Vérifie si on est sur la page synthèse
    if (document.getElementById('progressBar')) {
        console.log("✅ Barre de progression trouvée, lancement simulation...");
        startSyntheseSimulation();
    } else {
        console.log("❌ Pas de barre de progression sur cette page");
    }
});

function startSyntheseSimulation() {
    
    const progressBar = document.getElementById('progressBar');
    const resultContainer = document.getElementById('resultContainer');
    const lancerBtn = document.getElementById('lancerBtn');
    
    console.log("🚀 Simulation démarrée");
    
    let progress = 0;
    
    // Désactiver le bouton
    if (lancerBtn) {
        lancerBtn.disabled = true;
        console.log("🔘 Bouton désactivé");
    }
    
    // Simulation de progression
    const interval = setInterval(function() {
        
        progress += 10; // Augmentation fixe pour tester
        console.log("📊 Progression : " + progress + "%");
        
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
            console.log("✅ Progression terminée");
            
            // Afficher le résultat
            setTimeout(function() {
                completeSynthese();
            }, 500);
        }
        
        if (progressBar) {
            progressBar.style.width = progress + '%';
            progressBar.textContent = progress + '%';
        }
        
    }, 500); // Toutes les 500ms
}

function completeSynthese() {
    console.log("🎯 Affichage du résultat");
    
    const resultContainer = document.getElementById('resultContainer');
    const syntheseResult = document.getElementById('syntheseResult');
    const syntheseMessage = document.getElementById('syntheseMessage');
    
    if (resultContainer && syntheseResult && syntheseMessage) {
        
      
        
        resultContainer.style.display = 'block';
        console.log("✅ Résultat affiché");
    } else {
        console.log("❌ Éléments résultat non trouvés");
    }
}
// Charger vers le séquenceur
function loadSequence(sequence) {
    localStorage.setItem("loadedSequence", sequence);
    window.location.href = "/labgenius/sequenceur.php";
}

// Ajouter en favori
function favoriteSequence(sequence) {
    let favorites = JSON.parse(localStorage.getItem("favorites")) || [];

    if (!favorites.includes(sequence)) {
        favorites.push(sequence);
        localStorage.setItem("favorites", JSON.stringify(favorites));
        alert("Ajouté aux favoris !");
        displayFavorites();
    }
}

// Afficher favoris
function displayFavorites() {
    let favorites = JSON.parse(localStorage.getItem("favorites")) || [];
    const list = document.getElementById("favoritesList");

    if (!list) return;

    list.innerHTML = "";

    favorites.forEach(seq => {
        let li = document.createElement("li");
        li.textContent = seq;
        list.appendChild(li);
    });
}

document.addEventListener("DOMContentLoaded", displayFavorites);
