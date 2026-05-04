/**
 * Rend une carte cliquable responsive.
 * Les coordonnées originales des zones <area> sont sauvegardées,
 * puis recalculées selon la taille réelle affichée de l'image.
 * @param {string} idImage Identifiant de l'image.
 * @param {string} idCarte Identifiant de la balise <map>.
 * @returns {void}
 */
function adapterCarteCliquable(idImage, idCarte) {
    const imageCarte = document.getElementById(idImage);
    const carteCliquable = document.getElementById(idCarte);
    /*
     * Arrête la fonction si l'image ou la carte n'existe pas.
     */
    if (!imageCarte || !carteCliquable) {
        return;
    }
    /*
     * Récupère toutes les zones cliquables de la carte.
     */
    const zonesCliquables = carteCliquable.querySelectorAll('area');
    /*
     * Arrête la fonction s'il n'y a aucune zone cliquable.
     */
    if (zonesCliquables.length === 0) {
        return;
    }
    /*
     * Sauvegarde les coordonnées originales des zones.
     * On sauvegarde toujours les coordonnées de départ, car les coordonnées
     * dans l'attribut coords sont ensuite modifiées quand l'image est redimensionnée.
     */
    zonesCliquables.forEach(function (zoneCliquable) {
        if (!zoneCliquable.dataset.coordonneesOrigine) {
            zoneCliquable.dataset.coordonneesOrigine = zoneCliquable.coords;
        }
    });
    /**
     * Recalcule les coordonnées des zones cliquables.
     *
     * @returns {void}
     */
    function recalculerZonesCliquables() {
        const largeurImageOriginale = imageCarte.naturalWidth;
        const hauteurImageOriginale = imageCarte.naturalHeight;
        /*
         * getBoundingClientRect() donne la vraie taille affichée à l'écran.
         * C'est plus fiable que clientWidth/clientHeight dans certains cas.
         */
        const rectangleImage = imageCarte.getBoundingClientRect();
        const largeurImageAffichee = rectangleImage.width;
        const hauteurImageAffichee = rectangleImage.height;
        /*
         * Arrête le recalcul si les dimensions sont indisponibles.
         */
        if (
            largeurImageOriginale <= 0 ||
            hauteurImageOriginale <= 0 ||
            largeurImageAffichee <= 0 ||
            hauteurImageAffichee <= 0
        ) {
            return;
        }
        /*
         * Calcule les coefficients de redimensionnement.
         */
        const coefficientLargeur = largeurImageAffichee / largeurImageOriginale;
        const coefficientHauteur = hauteurImageAffichee / hauteurImageOriginale;
        /*
         * Met à jour les coordonnées de chaque zone.
         */
        zonesCliquables.forEach(function (zoneCliquable) {
            const coordonneesOrigine = zoneCliquable.dataset.coordonneesOrigine
                .split(',')
                .map(function (coordonnee) {
                    return Number(coordonnee.trim());
                });
            /*
             * Si une coordonnée est invalide, on ignore cette zone.
             */
            if (coordonneesOrigine.some(Number.isNaN)) {
                return;
            }
            const nouvellesCoordonnees = coordonneesOrigine.map(function (coordonnee, position) {
                /*
                 * Les coordonnées paires sont les X.
                 * Les coordonnées impaires sont les Y.
                 */
                if (position % 2 === 0) {
                    return Math.round(coordonnee * coefficientLargeur);
                }
                return Math.round(coordonnee * coefficientHauteur);
            });
            zoneCliquable.coords = nouvellesCoordonnees.join(',');
        });
    }
    /**
     * Lance plusieurs recalculs courts pour éviter les problèmes
     * si le CSS, les polices ou l'image changent la taille juste après le chargement.
     *
     * @returns {void}
     */
    function lancerRecalculAvecDelai() {
        recalculerZonesCliquables();
        setTimeout(recalculerZonesCliquables, 100);
        setTimeout(recalculerZonesCliquables, 300);
        setTimeout(recalculerZonesCliquables, 700);
    }
    /*
     * Lance le recalcul quand l'image est disponible.
     */
    if (imageCarte.complete && imageCarte.naturalWidth > 0) {
        lancerRecalculAvecDelai();
    } else {
        imageCarte.addEventListener('load', lancerRecalculAvecDelai);
    }
    /*
     * Recalcule les zones quand la fenêtre change de taille.
     */
    window.addEventListener('resize', recalculerZonesCliquables);
    /*
     * Recalcule aussi si la taille réelle de l'image change,
     * par exemple à cause du CSS responsive.
     */
    if ('ResizeObserver' in window) {
        const observateurRedimensionnement = new ResizeObserver(function () {
            recalculerZonesCliquables();
        });
        observateurRedimensionnement.observe(imageCarte);
    }
}
/**
 * Crée ou récupère l'info-bulle du graphique.
 *
 * L'info-bulle affiche le nom de la ville
 * et le nombre de consultations au survol.
 *
 * @returns {HTMLElement} Élément HTML de l'info-bulle.
 */
function creerInfoBulleDuGraphique() {
    let infoBulle = document.getElementById('bulle-info-graphique');
    /*
     * Crée l'info-bulle seulement si elle n'existe pas déjà.
     */
    if (!infoBulle) {
        infoBulle = document.createElement('article');
        infoBulle.id = 'bulle-info-graphique';
        infoBulle.style.position = 'absolute';
        infoBulle.style.display = 'none';
        infoBulle.style.padding = '10px 12px';
        infoBulle.style.backgroundColor = '#111827';
        infoBulle.style.color = '#ffffff';
        infoBulle.style.borderRadius = '10px';
        infoBulle.style.boxShadow = '0 10px 24px rgba(0, 0, 0, 0.18)';
        infoBulle.style.fontSize = '14px';
        infoBulle.style.lineHeight = '1.4';
        infoBulle.style.pointerEvents = 'none';
        infoBulle.style.zIndex = '9999';
        document.body.appendChild(infoBulle);
    }
    return infoBulle;
}
/**
 * Dessine le graphique des villes consultées.
 *
 * Les données sont lues depuis les attributs data-labels
 * et data-values du canvas.
 *
 * @returns {void}
 */
function dessinerGraphiqueDesVilles() {
    const zoneGraphique = document.getElementById('graphique-villes-consultees');
    /*
     * Arrête la fonction si le canvas n'existe pas.
     */
    if (!zoneGraphique) {
        return;
    }
    let nomsVilles = [];
    let nombresConsultations = [];
    /*
     * Lit les données JSON stockées dans le canvas.
     */
    try {
        nomsVilles = JSON.parse(zoneGraphique.dataset.labels || '[]');
        nombresConsultations = JSON.parse(zoneGraphique.dataset.values || '[]');
    } catch (erreur) {
        console.error('Erreur lors de la lecture des données du graphique :', erreur);
        return;
    }
    /*
     * Vérifie que les données sont exploitables.
     */
    if (
        !Array.isArray(nomsVilles) ||
        !Array.isArray(nombresConsultations) ||
        nomsVilles.length === 0 ||
        nombresConsultations.length === 0
    ) {
        return;
    }
    const contexteDessin = zoneGraphique.getContext('2d');
    /*
     * Arrête la fonction si le contexte Canvas est indisponible.
     */
    if (!contexteDessin) {
        return;
    }
    const infoBulle = creerInfoBulleDuGraphique();
    const largeurGraphique = zoneGraphique.width;
    const hauteurGraphique = zoneGraphique.height;
    const margeGauche = 95;
    const margeDroite = 55;
    const margeHaut = 45;
    const margeBas = 125;
    const largeurZoneDessin = largeurGraphique - margeGauche - margeDroite;
    const hauteurZoneDessin = hauteurGraphique - margeHaut - margeBas;
    const maximumConsultations = Math.max(...nombresConsultations.map(Number), 1);
    const nombreGraduations = 5;
    /*
     * Ajoute une marge pour éviter que la première barre
     * colle à l'axe vertical.
     */
    const margeInterneAxeX = 45;
    const largeurUtileBarres = largeurZoneDessin - margeInterneAxeX * 2;
    const espaceParVille = largeurUtileBarres / nombresConsultations.length;
    const largeurBarre = Math.min(espaceParVille * 0.58, 90);
    let indexBarreSurvolee = -1;
    let listeBarres = [];
    /**
     * Dessine le fond blanc du graphique.
     *
     * @returns {void}
     */
    function dessinerFond() {
        contexteDessin.clearRect(0, 0, largeurGraphique, hauteurGraphique);
        contexteDessin.fillStyle = '#ffffff';
        contexteDessin.fillRect(0, 0, largeurGraphique, hauteurGraphique);
    }
    /**
     * Dessine le titre du graphique.
     *
     * @returns {void}
     */
    function dessinerTitre() {
        contexteDessin.fillStyle = '#111827';
        contexteDessin.font = 'bold 16px Arial, sans-serif';
        contexteDessin.textAlign = 'left';
        contexteDessin.fillText('Villes les plus consultées', margeGauche, 26);
    }
    /**
     * Dessine l'axe vertical et ses graduations.
     *
     * @returns {void}
     */
    function dessinerAxeVertical() {
        contexteDessin.strokeStyle = '#1f2937';
        contexteDessin.lineWidth = 2;
        contexteDessin.beginPath();
        contexteDessin.moveTo(margeGauche, margeHaut);
        contexteDessin.lineTo(margeGauche, margeHaut + hauteurZoneDessin);
        contexteDessin.stroke();
        for (let i = 0; i <= nombreGraduations; i++) {
            const positionY = margeHaut + (hauteurZoneDessin / nombreGraduations) * i;
            const valeurGraduation = Math.round(
                maximumConsultations - (maximumConsultations / nombreGraduations) * i
            );
            contexteDessin.strokeStyle = '#e5e7eb';
            contexteDessin.lineWidth = 1;
            contexteDessin.beginPath();
            contexteDessin.moveTo(margeGauche, positionY);
            contexteDessin.lineTo(largeurGraphique - margeDroite, positionY);
            contexteDessin.stroke();
            contexteDessin.strokeStyle = '#1f2937';
            contexteDessin.lineWidth = 1.5;
            contexteDessin.beginPath();
            contexteDessin.moveTo(margeGauche - 6, positionY);
            contexteDessin.lineTo(margeGauche, positionY);
            contexteDessin.stroke();
            contexteDessin.fillStyle = '#374151';
            contexteDessin.font = '12px Arial, sans-serif';
            contexteDessin.textAlign = 'right';
            contexteDessin.fillText(String(valeurGraduation), margeGauche - 10, positionY + 4);
        }
        contexteDessin.save();
        contexteDessin.translate(28, margeHaut + hauteurZoneDessin / 2);
        contexteDessin.rotate(-Math.PI / 2);
        contexteDessin.fillStyle = '#1f2937';
        contexteDessin.font = 'bold 13px Arial, sans-serif';
        contexteDessin.textAlign = 'center';
        contexteDessin.fillText('Nombre de consultations', 0, 0);
        contexteDessin.restore();
    }
    /**
     * Dessine l'axe horizontal du graphique.
     *
     * @returns {void}
     */
    function dessinerAxeHorizontal() {
        const positionAxeHorizontal = margeHaut + hauteurZoneDessin;
        contexteDessin.strokeStyle = '#1f2937';
        contexteDessin.lineWidth = 2;
        contexteDessin.beginPath();
        contexteDessin.moveTo(margeGauche, positionAxeHorizontal);
        contexteDessin.lineTo(largeurGraphique - margeDroite, positionAxeHorizontal);
        contexteDessin.stroke();
        for (let i = 0; i < nombresConsultations.length; i++) {
            const centreVilleX =
                margeGauche +
                margeInterneAxeX +
                i * espaceParVille +
                espaceParVille / 2;
            contexteDessin.strokeStyle = '#1f2937';
            contexteDessin.lineWidth = 1.5;
            contexteDessin.beginPath();
            contexteDessin.moveTo(centreVilleX, positionAxeHorizontal);
            contexteDessin.lineTo(centreVilleX, positionAxeHorizontal + 6);
            contexteDessin.stroke();
        }
        contexteDessin.fillStyle = '#1f2937';
        contexteDessin.font = 'bold 13px Arial, sans-serif';
        contexteDessin.textAlign = 'center';
        contexteDessin.fillText('Villes', margeGauche + largeurZoneDessin / 2, hauteurGraphique - 22);
    }
     /**
     * Dessine les barres du graphique.
     *
     * @returns {void}
     */
    function dessinerBarres() {
        listeBarres = [];
        for (let i = 0; i < nombresConsultations.length; i++) {
            const nombreConsultations = Number(nombresConsultations[i]);
            const nomVille = String(nomsVilles[i]);
            const hauteurBarreCalculee = (nombreConsultations / maximumConsultations) * hauteurZoneDessin;
            const positionX =
                margeGauche +
                margeInterneAxeX +
                i * espaceParVille +
                (espaceParVille - largeurBarre) / 2;
            const positionY = margeHaut + hauteurZoneDessin - hauteurBarreCalculee;
            const centreBarreX = positionX + largeurBarre / 2;
            contexteDessin.fillStyle = i === indexBarreSurvolee ? '#1d4ed8' : '#3b82f6';
            contexteDessin.fillRect(positionX, positionY, largeurBarre, hauteurBarreCalculee);
            if (i === indexBarreSurvolee) {
                contexteDessin.strokeStyle = '#93c5fd';
                contexteDessin.lineWidth = 2;
                contexteDessin.strokeRect(positionX, positionY, largeurBarre, hauteurBarreCalculee);
            }
            contexteDessin.fillStyle = '#1f2937';
            contexteDessin.font = 'bold 13px Arial, sans-serif';
            contexteDessin.textAlign = 'center';
            contexteDessin.fillText(String(nombreConsultations), centreBarreX, positionY - 8);
            let nomVilleAffiche = nomVille;
            if (nomVilleAffiche.length > 12) {
                nomVilleAffiche = nomVilleAffiche.substring(0, 12) + '...';
            }
            contexteDessin.fillStyle = '#374151';
            contexteDessin.font = '12px Arial, sans-serif';
            contexteDessin.textAlign = 'center';
            contexteDessin.fillText(nomVilleAffiche, centreBarreX, margeHaut + hauteurZoneDessin + 24);
            listeBarres.push({
                x: positionX,
                y: positionY,
                largeur: largeurBarre,
                hauteur: hauteurBarreCalculee,
                nomVille: nomVille,
                nombreConsultations: nombreConsultations
            });
        }
    }
     /**
     * Redessine entièrement le graphique.
     * @returns {void}
     */
    function dessinerToutLeGraphique() {
        dessinerFond();
        dessinerTitre();
        dessinerAxeVertical();
        dessinerAxeHorizontal();
        dessinerBarres();
    }
    /**
     * Détermine si la souris survole une barre.
     * @param {number} positionX Position horizontale de la souris.
     * @param {number} positionY Position verticale de la souris.
     * @returns {number} Index de la barre survolée, ou -1.
     */
    function trouverBarreSurvolee(positionX, positionY) {
        for (let i = 0; i < listeBarres.length; i++) {
            const barre = listeBarres[i];
            if (
                positionX >= barre.x &&
                positionX <= barre.x + barre.largeur &&
                positionY >= barre.y &&
                positionY <= barre.y + barre.hauteur
            ) {
                return i;
            }
        }
       return -1;
    }
    /*
     * Gère le survol des barres du graphique.
     */
    zoneGraphique.addEventListener('mousemove', function (evenement) {
        const rectangle = zoneGraphique.getBoundingClientRect();
        const positionX = (evenement.clientX - rectangle.left) * (zoneGraphique.width / rectangle.width);
        const positionY = (evenement.clientY - rectangle.top) * (zoneGraphique.height / rectangle.height);
        indexBarreSurvolee = trouverBarreSurvolee(positionX, positionY);
        dessinerToutLeGraphique();
        if (indexBarreSurvolee === -1) {
            infoBulle.style.display = 'none';
            zoneGraphique.style.cursor = 'default';
            return;
        }
        const barreSurvolee = listeBarres[indexBarreSurvolee];
        infoBulle.innerHTML =
            '<strong>' + barreSurvolee.nomVille + '</strong><br>' +
            barreSurvolee.nombreConsultations + ' consultation(s)';
        infoBulle.style.left = evenement.pageX + 12 + 'px';
        infoBulle.style.top = evenement.pageY - 10 + 'px';
        infoBulle.style.display = 'block';
        zoneGraphique.style.cursor = 'pointer';
    });
     /*
     * Réinitialise le graphique quand la souris quitte le canvas.
     */
    zoneGraphique.addEventListener('mouseleave', function () {
        indexBarreSurvolee = -1;
        infoBulle.style.display = 'none';
        zoneGraphique.style.cursor = 'default';
        dessinerToutLeGraphique();
    });
    /*
     * Premier affichage du graphique.
     */
    dessinerToutLeGraphique();
}
document.addEventListener('DOMContentLoaded', function () {
    adapterCarteCliquable('carte-france-visuel', 'zones-france');
    dessinerGraphiqueDesVilles();
});