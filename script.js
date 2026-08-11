const selectProduit = document.getElementById('produit_id');
const inputQuantite = document.getElementById('quantite_commandee');
const priceValue = document.getElementById('priceValue');
const contactInput = document.getElementById('contact');

function formatMoney(valeur) {
    return valeur.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 }) + ' F CFA';
}
