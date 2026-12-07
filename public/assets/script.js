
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

// Le champ contact ne doit accepter que des chiffres
if (contactInput) {
    contactInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
}

// Menu hamburger
const hamburgerBtn = document.getElementById('hamburgerBtn');
const navWrapper = document.getElementById('navWrapper');

if (hamburgerBtn && navWrapper) {
    hamburgerBtn.addEventListener('click', () => {
        const isOpen = navWrapper.classList.toggle('open');
        hamburgerBtn.classList.toggle('active', isOpen);
        hamburgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
}

const accountTrigger = document.getElementById('accountTrigger');
const accountDropdown = document.getElementById('accountDropdown');

if (accountTrigger && accountDropdown) {
    accountTrigger.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = accountDropdown.classList.toggle('open');
        accountTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (e) {
        if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
            accountDropdown.classList.remove('open');
            accountTrigger.setAttribute('aria-expanded', 'false');
        }
    });
}

/* Modale de commande - page d'accueil (catalogue e-commerce)     */

(function () {
    const modalCommande = document.getElementById('modalCommande');
    const modalConfirmation = document.getElementById('modalConfirmationCommande');
    if (!modalCommande || !modalConfirmation) return; // On n'est pas sur la page d'accueil

    const modalProductName = document.getElementById('modalProductName');
    const modalProduitId = document.getElementById('modalProduitId');
    const modalQuantite = document.getElementById('modalQuantite');
    const modalTelephone = document.getElementById('modalTelephone');
    const modalPriceValue = document.getElementById('modalPriceValue');
    const modalErrorMsg = document.getElementById('modalErrorMsg');
    const formCommandeModal = document.getElementById('formCommandeModal');
    const btnAnnulerCommande = document.getElementById('btnAnnulerCommande');
    const btnFermerConfirmation = document.getElementById('btnFermerConfirmation');
    const confirmationMessage = document.getElementById('confirmationMessage');

    let currentPrix = 0;
    let currentStock = 0;
    let currentCard = null;

    function formatMoneyCFA(valeur) {
        return valeur.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 }) + ' F CFA';
    }

    function majMontantModal() {
        const quantite = parseInt(modalQuantite.value, 10);
        if (isNaN(quantite) || quantite <= 0) {
            modalPriceValue.textContent = formatMoneyCFA(0);
            return;
        }
        modalPriceValue.textContent = formatMoneyCFA(currentPrix * quantite);
    }

    function ouvrirModaleCommande(bouton) {
        const { id, nom, prix, stock } = bouton.dataset;
        currentPrix = parseFloat(prix);
        currentStock = parseInt(stock, 10);
        currentCard = bouton.closest('.product-card');

        modalProductName.textContent = 'Commander : ' + nom;
        modalProduitId.value = id;
        modalQuantite.value = 1;
        modalQuantite.max = currentStock;
        modalTelephone.value = '';
        modalErrorMsg.style.display = 'none';
        modalErrorMsg.textContent = '';
        majMontantModal();

        modalCommande.classList.add('show');
    }

    document.querySelectorAll('.btn-commander[data-id]').forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            ouvrirModaleCommande(bouton);
        });
    });

    if (modalQuantite) {
        modalQuantite.addEventListener('input', majMontantModal);
    }

    if (modalTelephone) {
        modalTelephone.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+\s]/g, '');
        });
    }

    if (btnAnnulerCommande) {
        btnAnnulerCommande.addEventListener('click', function () {
            modalCommande.classList.remove('show');
        });
    }

    if (btnFermerConfirmation) {
        btnFermerConfirmation.addEventListener('click', function () {
            modalConfirmation.classList.remove('show');
        });
    }

    if (formCommandeModal) {
        formCommandeModal.addEventListener('submit', function (e) {
            e.preventDefault();

            const quantite = parseInt(modalQuantite.value, 10);
            if (isNaN(quantite) || quantite <= 0) {
                modalErrorMsg.textContent = 'Veuillez saisir une quantité valide.';
                modalErrorMsg.style.display = 'block';
                return;
            }
            if (quantite > currentStock) {
                modalErrorMsg.textContent = 'La quantité dépasse le stock disponible (' + currentStock + ').';
                modalErrorMsg.style.display = 'block';
                return;
            }
            if (modalTelephone.value.trim() === '') {
                modalErrorMsg.textContent = 'Veuillez renseigner votre numéro de téléphone.';
                modalErrorMsg.style.display = 'block';
                return;
            }

            const formData = new FormData();
            formData.append('produit_id', modalProduitId.value);
            formData.append('quantite', quantite);
            formData.append('telephone', modalTelephone.value.trim());
            formData.append('csrf_token', document.getElementById('modalCsrfToken').value);

            const btnLancer = document.getElementById('btnLancerCommande');
            btnLancer.disabled = true;
            btnLancer.textContent = 'Traitement...';

            fetch('commander.php', {
                method: 'POST',
                body: formData
            })
                .then(function (response) {
                    if (response.status === 401) {
                        window.location.href = 'connexion.php';
                        return null;
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (!data) return;

                    if (!data.success) {
                        modalErrorMsg.textContent = data.message || "Une erreur est survenue.";
                        modalErrorMsg.style.display = 'block';
                        return;
                    }

                    // Succès : fermer la modale de commande, ouvrir la confirmation
                    modalCommande.classList.remove('show');
                    confirmationMessage.textContent = data.message || 'Votre commande a été enregistrée avec succès !';
                    modalConfirmation.classList.add('show');

                    // Mettre à jour l'affichage du stock sur la fiche produit
                    if (currentCard) {
                        const stockEl = currentCard.querySelector('.product-stock');
                        const boutonEl = currentCard.querySelector('.btn-commander');
                        const nouveauStock = data.nouveau_stock;

                        if (stockEl) {
                            if (nouveauStock <= 0) {
                                stockEl.textContent = 'Rupture de stock';
                                stockEl.classList.add('stock-out');

                                // Badge « Rupture » sur l'image, comme au chargement de la page
                                const imageEl = currentCard.querySelector('.product-image');
                                if (imageEl && !imageEl.querySelector('.product-badge')) {
                                    const badge = document.createElement('span');
                                    badge.className = 'product-badge';
                                    badge.textContent = 'Rupture';
                                    imageEl.appendChild(badge);
                                }
                            } else {
                                stockEl.textContent = nouveauStock + ' en stock';
                            }
                        }

                        if (boutonEl && nouveauStock <= 0) {
                            boutonEl.disabled = true;
                            boutonEl.textContent = 'Indisponible';
                        } else if (boutonEl) {
                            boutonEl.dataset.stock = nouveauStock;
                        }
                    }
                })
                .catch(function () {
                    modalErrorMsg.textContent = "Une erreur réseau est survenue. Merci de réessayer.";
                    modalErrorMsg.style.display = 'block';
                })
                .finally(function () {
                    btnLancer.disabled = false;
                    btnLancer.textContent = 'Lancer la commande';
                });
        });
    }
})();