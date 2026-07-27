/**
 * Scripts principaux du thème Motaphoto
 * - Gestion de l'ouverture/fermeture de la modale de contact
 * - Gestion du menu burger (mobile)
 *
 * La lightbox et la pagination Ajax ont ajoutées
 * dans des fichiers séparés pour respecter le principe Green IT
 * (ne charger que le JS nécessaire à chaque page).
 */

document.addEventListener('DOMContentLoaded', function () {

	/* ---------------------------------
	   Modale de contact
	--------------------------------- */
	const openTriggers = document.querySelectorAll('[data-modal-open]');
	const closeTriggers = document.querySelectorAll('[data-modal-close]');

	openTriggers.forEach(function (trigger) {
		trigger.addEventListener('click', function () {
			const modalId = trigger.getAttribute('data-modal-open');
			const modal = document.getElementById(modalId);
			if (modal) {
				modal.classList.add('is-active');
				document.body.style.overflow = 'hidden';
			}
		});
	});

	closeTriggers.forEach(function (trigger) {
		trigger.addEventListener('click', function () {
			const modal = trigger.closest('.contact-modal');
			if (modal) {
				modal.classList.remove('is-active');
				document.body.style.overflow = '';
			}
		});
	});

	// Fermeture au clic en dehors du contenu de la modale
	document.querySelectorAll('.contact-modal').forEach(function (modal) {
		modal.addEventListener('click', function (e) {
			if (e.target === modal) {
				modal.classList.remove('is-active');
				document.body.style.overflow = '';
			}
		});
	});

	// Fermeture avec la touche Échap
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			document.querySelectorAll('.contact-modal.is-active').forEach(function (modal) {
				modal.classList.remove('is-active');
				document.body.style.overflow = '';
			});
		}
	});
openTriggers.forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
        e.preventDefault(); // empêche le "#" de faire défiler la page
        const modalId = trigger.getAttribute('data-modal-open');
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('is-active');
            document.body.style.overflow = 'hidden';
        }
    });
});
	/* ---------------------------------
	   Menu burger (mobile)
	--------------------------------- */
	const burger = document.querySelector('.burger-menu');
	const nav = document.querySelector('.main-nav');

	if (burger && nav) {
		burger.addEventListener('click', function () {
			burger.classList.toggle('is-open');
			nav.classList.toggle('is-open');
		});
	}

});
