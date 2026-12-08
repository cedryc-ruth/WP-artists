/* Script combiné : Filtres + Recherche + Compteur */
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.querySelector('.ga-annuaire-wrapper');
    if (!wrapper) return; // Ne rien exécuter si le shortcode n'est pas sur la page

    const boutons = wrapper.querySelectorAll('.ga-filtre-btn');
    const champRecherche = wrapper.querySelector('#ga-recherche');
    const cartes = wrapper.querySelectorAll('.ga-carte-artiste');
    const compteurEl = wrapper.querySelector('#ga-nombre-affiches');
    const libelleEl = wrapper.querySelector('#ga-libelle-compteur');
    const messageVide = wrapper.querySelector('#ga-aucun-resultat');

    let filtreActif = 'tous';
    let texteRecherche = '';

    function normaliserTexte(str) {
        return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function mettreAJourAffichage() {
        let visibles = 0;

        cartes.forEach(function(carte) {
            const typesArtiste = carte.getAttribute('data-types').split(' ');
            const nomArtiste = normaliserTexte(carte.getAttribute('data-nom'));

            const correspondAuType = (filtreActif === 'tous' || typesArtiste.includes(filtreActif));
            const correspondALaRecherche = (texteRecherche === '' || nomArtiste.includes(texteRecherche));

            if (correspondAuType && correspondALaRecherche) {
                carte.classList.remove('ga-cache');
                visibles++;
            } else {
                carte.classList.add('ga-cache');
            }
        });

        compteurEl.textContent = visibles;
        libelleEl.textContent = (visibles > 1) ? 'artistes affichés' : 'artiste affiché';
        messageVide.style.display = (visibles === 0) ? 'block' : 'none';
    }

    boutons.forEach(function(bouton) {
        bouton.addEventListener('click', function() {
            boutons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            filtreActif = this.getAttribute('data-filtre');
            mettreAJourAffichage();
        });
    });

    if (champRecherche) {
        champRecherche.addEventListener('input', function() {
            texteRecherche = normaliserTexte(this.value);
            mettreAJourAffichage();
        });
    }
});
