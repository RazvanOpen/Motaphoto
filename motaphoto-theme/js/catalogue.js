/**
 * Catalogue de la page d'accueil : filtres, tri, pagination infinie.
 * S'appuie sur l'API REST de WordPress (wp-json), pas de reload de page,
 * conformément aux spécifications et au principe Green IT (pas d'appel superflu).
 *
 * Nécessite que motaphotoData soit défini (voir wp_localize_script dans functions.php)
 */

document.addEventListener('DOMContentLoaded', function () {

	const grid       = document.getElementById('photo-grid');
	const loadMoreBtn = document.getElementById('load-more');
	const filterCategorie = document.getElementById('filter-categorie');
	const filterFormat    = document.getElementById('filter-format');
	const filterSort      = document.getElementById('filter-sort');

	if (!grid || typeof motaphotoData === 'undefined') {
		return; // sécurité : si on n'est pas sur la page d'accueil, on ne fait rien
	}

	const PER_PAGE = 8;
	// On part de l'offset déjà indiqué par le bouton (8, car front-page.php a déjà
	// affiché les 8 premières photos côté PHP). Sans ça, le premier clic sur
	// "Charger plus" redemandait l'offset 0 et dupliquait les 8 mêmes photos.
	let currentOffset = parseInt(loadMoreBtn.dataset.offset, 10) || 0;

	/**
	 * Construit l'URL de l'API REST selon les filtres actifs
	 */
	function buildRequestUrl(offset) {
		const url = new URL(motaphotoData.restUrl);
		url.searchParams.set('_embed', '1'); // récupère l'image + les termes de taxonomie en une seule requête
		url.searchParams.set('per_page', PER_PAGE);
		url.searchParams.set('offset', offset);
		url.searchParams.set('orderby', 'date');
		url.searchParams.set('order', filterSort.value); // asc ou desc

		if (filterCategorie.value) {
			url.searchParams.set(motaphotoData.taxCategory, filterCategorie.value);
		}
		// ⚠️ Le filtre "format" n'est PAS envoyé à l'API WordPress : un bug non résolu
		// côté serveur empêche ce filtre de fonctionner correctement pour cette taxonomie
		// précise. On filtre donc "format" nous-mêmes, après réception, voir filterByFormat().

		return url.toString();
	}

	/**
	 * Extrait l'ID du terme "format" d'une photo depuis les données _embedded
	 * (utilisé pour filtrer côté navigateur, voir buildRequestUrl)
	 */
	function getFormatTermId(photo) {
		if (!photo._embedded || !photo._embedded['wp:term']) {
			return null;
		}
		for (const termGroup of photo._embedded['wp:term']) {
			for (const term of termGroup) {
				if (term.taxonomy === motaphotoData.taxFormat) {
					return term.id;
				}
			}
		}
		return null;
	}

	/**
	 * Extrait le nom de la catégorie d'une photo depuis les données _embedded
	 */
	function getCategoryName(photo) {
		if (!photo._embedded || !photo._embedded['wp:term']) {
			return '';
		}
		// wp:term est un tableau de tableaux (un par taxonomie attachée au post)
		for (const termGroup of photo._embedded['wp:term']) {
			for (const term of termGroup) {
				if (term.taxonomy === motaphotoData.taxCategory) {
					return term.name;
				}
			}
		}
		return '';
	}

	/**
	 * Extrait l'URL de l'image mise en avant (taille "card" si dispo, sinon full)
	 */
	function getThumbnailUrl(photo) {
		if (!photo._embedded || !photo._embedded['wp:featuredmedia']) {
			return '';
		}
		const media = photo._embedded['wp:featuredmedia'][0];
		if (!media || !media.media_details) {
			return media ? media.source_url : '';
		}
		const sizes = media.media_details.sizes;
		if (sizes && sizes['motaphoto-card']) {
			return sizes['motaphoto-card'].source_url;
		}
		return media.source_url;
	}

	/**
	 * Construit le HTML d'une vignette (même structure que template-parts/photo-block.php)
	 */
	function renderPhotoBlock(photo) {
		const title    = photo.title.rendered;
		const link     = photo.link;
		const thumb    = getThumbnailUrl(photo);
		const category = getCategoryName(photo);

		const block = document.createElement('div');
		block.className = 'photo-block';
		// ⚠️ photo.acf n'existe que si SCF expose ses champs dans l'API REST
		// (option à activer dans SCF > Groupes de champs > Réglages > "Afficher dans REST").
		// Sans ça, la référence sera vide pour les photos chargées en Ajax uniquement.
		const reference = photo.acf && photo.acf.reference ? photo.acf.reference : '';

		block.innerHTML = `
			<a href="${link}" class="photo-block-link">
				<img src="${thumb}" alt="${title}" class="photo-block-img" loading="lazy">
				<div class="photo-block-overlay">
					<span class="photo-block-icon photo-block-icon-eye" aria-label="Voir les infos">👁</span>
				</div>
				<div class="photo-block-caption">
					<span class="photo-block-title">${title}</span>
					${category ? `<span class="photo-block-category">${category}</span>` : ''}
				</div>
			</a>
			<button
				class="photo-block-icon photo-block-icon-fullscreen"
				data-lightbox-open
				data-lightbox-image="${photo._embedded && photo._embedded['wp:featuredmedia'] ? photo._embedded['wp:featuredmedia'][0].source_url : ''}"
				data-lightbox-title="${title}"
				data-lightbox-reference="${reference}"
				data-lightbox-category="${category}"
				aria-label="Voir en plein écran"
			>⛶</button>
		`;
		return block;
	}

	/**
	 * Récupère les photos et les affiche (append = ajout, sinon on remplace la grille)
	 */
	function fetchPhotos(offset, append) {
		loadMoreBtn.textContent = 'Chargement...';
		loadMoreBtn.disabled = true;

		fetch(buildRequestUrl(offset))
			.then(function (response) {
				const totalPages = parseInt(response.headers.get('X-WP-TotalPages') || '1', 10);
				return response.json().then(function (photos) {
					return { photos: photos, totalPages: totalPages };
				});
			})
			.then(function (data) {
				if (!append) {
					grid.innerHTML = '';
				}

				// Filtre "format" appliqué ici, côté navigateur (voir buildRequestUrl)
				let photos = data.photos;
				if (filterFormat.value) {
					const wantedFormatId = parseInt(filterFormat.value, 10);
					photos = photos.filter(function (photo) {
						return getFormatTermId(photo) === wantedFormatId;
					});
				}

				photos.forEach(function (photo) {
					grid.appendChild(renderPhotoBlock(photo));
				});

				currentOffset = offset + data.photos.length;
				loadMoreBtn.dataset.offset = currentOffset;

				// On cache le bouton "Charger plus" s'il n'y a plus rien à charger
				const hasMore = data.photos.length === PER_PAGE;
				loadMoreBtn.style.display = hasMore ? 'inline-block' : 'none';

				loadMoreBtn.textContent = 'Charger plus';
				loadMoreBtn.disabled = false;
			})
			.catch(function (error) {
				console.error('Erreur lors du chargement des photos :', error);
				loadMoreBtn.textContent = 'Charger plus';
				loadMoreBtn.disabled = false;
			});
	}

	// Clic sur "Charger plus" : on ajoute 8 photos de plus à la suite
	loadMoreBtn.addEventListener('click', function () {
		fetchPhotos(currentOffset, true);
	});

	// Changement d'un filtre ou du tri : on repart de zéro et on remplace la grille
	[filterCategorie, filterFormat, filterSort].forEach(function (select) {
		select.addEventListener('change', function () {
			currentOffset = 0;
			loadMoreBtn.style.display = 'inline-block';
			fetchPhotos(0, false);
		});
	});

});
