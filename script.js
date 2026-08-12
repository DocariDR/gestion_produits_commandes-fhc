const selectProduit = document.getElementById('produit_id');
const inputQuantite = document.getElementById('quantite_commandee');
const priceValue = document.getElementById('priceValue');
const contactInput = document.getElementById('contact');

function formatMoney(valeur) {
    return valeur.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 }) + ' F CFA';
}

function calculerPrix() {
    if (!selectProduit || !inputQuantite || !priceValue) return;

    const produitId = parseInt(selectProduit.value, 10);
    const quantite = parseInt(inputQuantite.value, 10);
    const produit = produits.find(p => p.id === produitId);

    if (!produit || isNaN(quantite) || quantite <= 0) {
        priceValue.textContent = formatMoney(0);
        return;
    }

    const total = produit.prix * quantite;
    priceValue.textContent = formatMoney(total);
}

if (selectProduit && inputQuantite) {
    selectProduit.addEventListener('change', calculerPrix);
    inputQuantite.addEventListener('input', calculerPrix);
    calculerPrix();
}