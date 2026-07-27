/**
 * Lightbox : affichage plein écran d'une photo, avec navigation.
 * Utilisée sur plusieurs pages (catalogue accueil, photos apparentées) —
 * voir footer.php pour la structure HTML, et style.css pour les styles.
 *
 * Fonctionne par délégation d'événements (document.addEventListener),
 * car certaines vignettes sont ajoutées dynamiquement en Ajax
 * (pagination infinie du catalogue) : des listeners posés une seule fois
 * au chargement de la page ne les "verraient" pas.
 */

document.addEventListener('DOMContentLoaded', function () {

	const lightbox      = document.getElementById('lightbox');
	const lightboxImage = lightbox ? lightbox.querySelector('.lightbox-image') : null;
	const lightboxRef   = lightbox ? lightbox.querySelector('.lightbox-reference') : null;
	const lightboxCat   = lightbox ? lightbox.querySelector('.lightbox-category') : null;

	if (!lightbox || !lightboxImage) {
		return; // sécurité : pas de lightbox sur cette page
	}

	let currentIndex = -1;

	/**
	 * Récupère la liste actuelle de toutes les vignettes "plein écran"
	 * présentes dans la page au moment de l'appel (recalculée à chaque fois,
	 * pour prendre en compte les photos ajoutées via "Charger plus")
	 */
	function getTriggers() {
		return Array.from(document.querySelectorAll('[data-lightbox-open]'));
	}

	/**
	 * Affiche la photo à l'index donné dans la lightbox
	 */
	function showPhoto(index) {
		const triggers = getTriggers();

		if (index < 0) {
			index = triggers.length - 1; // on boucle vers la fin
		}
		if (index >= triggers.length) {
			index = 0; // on boucle vers le début
		}

		const trigger = triggers[index];
		if (!trigger) {
			return;
		}

		lightboxImage.src = trigger.dataset.lightboxImage;
		lightboxImage.alt = trigger.dataset.lightboxTitle || '';

		if (lightboxRef) {
			lightboxRef.textContent = trigger.dataset.lightboxReference || '';
		}
		if (lightboxCat) {
			lightboxCat.textContent = trigger.dataset.lightboxCategory || '';
		}

		currentIndex = index;
	}

	function openLightbox(trigger) {
		const triggers = getTriggers();
		currentIndex = triggers.indexOf(trigger);
		showPhoto(currentIndex);

		lightbox.classList.add('is-active');
		document.body.style.overflow = 'hidden';
	}

	function closeLightbox() {
		lightbox.classList.remove('is-active');
		document.body.style.overflow = '';
		lightboxImage.src = ''; // on vide la source : pas de chargement d'image inutile pendant que c'est fermé (Green IT)
	}

	// Ouverture : clic sur n'importe quel bouton "plein écran" de la page
	document.addEventListener('click', function (e) {
		const trigger = e.target.closest('[data-lightbox-open]');
		if (trigger) {
			e.preventDefault();
			openLightbox(trigger);
		}
	});

	// Fermeture : bouton × ou clic sur l'overlay
	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-lightbox-close]')) {
			closeLightbox();
		}
	});

	// Navigation précédent/suivant
	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-lightbox-prev]')) {
			showPhoto(currentIndex - 1);
		}
		if (e.target.closest('[data-lightbox-next]')) {
			showPhoto(currentIndex + 1);
		}
	});

	// Navigation et fermeture au clavier (accessibilité)
	document.addEventListener('keydown', function (e) {
		if (!lightbox.classList.contains('is-active')) {
			return;
		}
		if (e.key === 'Escape') {
			closeLightbox();
		}
		if (e.key === 'ArrowLeft') {
			showPhoto(currentIndex - 1);
		}
		if (e.key === 'ArrowRight') {
			showPhoto(currentIndex + 1);
		}
	});

});
