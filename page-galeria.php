<?php
/**
 * Template Name: Galería de Colores
 */

// ACF Fields - Hero
$hero_titulo = get_field('galeria_hero_titulo') ?: 'Galería de Colores';
$hero_subtitulo = get_field('galeria_hero_subtitulo') ?: 'Una colección visual que captura la vibrante esencia de Caño Cristales y los secretos de La Macarena. Déjate inspirar por los colores.';
$hero_fondo = get_field('galeria_hero_fondo') ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEvJ9gfHdGyiT6bVoHl_3hbXYdGM5wfc-0sw3XXFXeSl4ne5K2nGwgY5DHrv1lu2YUXf5de1-vuhfS0HTrzHXMkmO6aDZ2-EX-kFqSEEToZ9Kv0g1Ah0C-bXZC-GzfgDhnESxnocdjjXmNvqxv2A7LvjQuTJPVUlccZbbEET_lnjYSOhdNMY0AxBrMM2VWRLmrjFbSir9Qp_iR609NxfTPPbca2Vrv2CbFM5-k273Ifk5PO7klSA1oQrsxGFkWXri7Yw2K3HUZQJ2k';

// ACF Fields - Sección Central
$seccion_titulo = get_field('galeria_seccion_titulo') ?: 'Sé parte del paisaje';
$seccion_desc = get_field('galeria_seccion_desc') ?: 'La verdadera magia de Caño Cristales no se puede capturar solo en imágenes; debe vivirse. Descubre nuestras expediciones de lujo diseñadas para conectarte con la naturaleza en su estado más puro.';
$btn_texto = get_field('galeria_btn_texto') ?: 'Reservar Expedición';
$btn_link = get_field('galeria_btn_link') ?: '#';

// ACF Fields - Carrusel de Imágenes (Con fallback por defecto de alta calidad)
$imagenes = get_field('galeria_imagenes');
if ( !$imagenes ) {
	$imagenes = array(
		array(
			'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD0kJKc8_R58_c2hjR9LuJe0H_6XojMuL8vrglF-Dm7bx2pLfhminDxmndkFF7T1DEpi_Uz4kdLQduRjNnts4MW1Evx6oQRbV0zQbyHKMATd49gNTGqDFJSTkzwH7FrdTpvI9OKto039g3Zdusf3cdI4x767qlP3G-eiQUTH7R5qgxnIH73SM830XUXUyKyO4abLcAK0Ky_w95xD81O2OtU4icmwiiPqLBRbJg-I4QACkLUZ8Ct8PKtM_ESSV0fknEIfoXXChKGKWxG',
			'titulo' => 'El Río de los Cinco Colores',
			'categoria' => 'paisajes'
		),
		array(
			'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBO28Pbd8JKfwhUwrxyf2032y63XVRLC5Ji1D1CWid_PYbPkb7HFN_zoRJFuxxEu_niE5stI6v-oDcl51FcRsCeJ--wSkrlFztqruqPNn-jVBbj2ZgnzgNcHB0xuPkdvbLRGoD3fHtHv934lcPlOu9EeKZO-xV30bwq1kr3eNeZEkdegqttNf4MeeMBZN6kK8DHy32_QlvpRZyn10uCmcDY_xx0wmSvItkPF998vBlJRaLvjhFLC730zafjPake1cQONRnf_avPiO3u',
			'titulo' => 'Cascada serena',
			'categoria' => 'paisajes'
		),
		array(
			'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDMkcWkU-yO9_pPhe0sDMHrDAZqcjPMAO3QLbN-XJZZMsaka9E8aWxHU6fcTcmx-Ru0jIjkgceL3JrLhQTRe56t99WTfSBEAZ3_sloQo8sYjkvmnu47aZ80ePzmDzlbS44ZVjWJiddXR1y68Kn4ecNyg1fwYyb5jxUAfCKfAWxNlBrVcuhRCRZvPjXmIncLZQaSc6haFr1KaWmYdXXbc46OS8mlfe3t_84HeNO9THG2X5p_5xQN0BNgbMY2Fy41sBIXgLx3tLAAgfUp',
			'titulo' => 'Cauce rocoso',
			'categoria' => 'paisajes'
		),
		array(
			'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAfMP8NMHyO8gDDhyN429RJu73WgMv7s4UYMCVs-QERBvVJwcNyMryNXomqJKoC7GrcAEixJFx-fuIW3Wb003UEjdSqqT0dY_uPR742UBv3_OR0EnJHyC-JjlubSlyhWaQZcMQaCJZfGs9jyEauGh4EVylQTgBOYmgPLE5q-hmds-vCZ6oCeI40VmIChI1W-TEau_ozfpt0c5eetiXPC7QUbqIm3nByM5TIUFwI1V7fqPF-iwIf37dHeWpzQOo3SP9GWgols6ltOzrI',
			'titulo' => 'Valle del río',
			'categoria' => 'paisajes'
		),
		array(
			'imagen' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDNeqHSs7NPuhvhbf728z97a6q1rTBAs_kDwhrpA2t2YI2IqcufZ3dzrR79tQ2Y1CQqQZnJkVGOKhRr45DQt4vy86IyyORayco9zy6TAsjMPCiD6xzawPr46FlNG04N8YoliVWuRad-z4xifu8sqoDDy1lR4ziJEw5w8ju3PKhv5Q9rGCOTNR-RO7hUWMrYMnez08cnEPkxMlfFGHjlWsHc0dWNsGwiYW99PCfPnr38bZWKxd-0hq0iXN75QoauI0ogPpDsJ2vxaJhQ',
			'titulo' => 'Detalle flora',
			'categoria' => 'flora_fauna'
		),
	);
}

// Convertiremos a formato seguro de Javascript para inyectar en el front
$js_slides = array();
foreach ( $imagenes as $item ) {
	$js_slides[] = array(
		'title' => esc_js( $item['titulo'] ),
		'category' => esc_js( $item['categoria'] )
	);
}
?>

<!DOCTYPE html><html lang="es" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title><?php the_title(); ?> | Caño Cristales</title>
<?php get_template_part( 'template-parts/head-tailwind' ); ?>
<style>
/* Gallery-specific styles */
.gallery-viewport {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
}
.gallery-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    z-index: 1;
    transform: translateX(100%);
    transition: transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1), opacity 0.8s ease, visibility 0.8s ease;
}
.gallery-slide.active {
    opacity: 1;
    visibility: visible;
    z-index: 2;
    transform: translateX(0%);
}
.gallery-slide.prev-slide {
    transform: translateX(-100%);
    opacity: 1;
    visibility: visible;
    z-index: 1;
}
.gallery-image-wrapper {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    transform: translateX(-20%);
    transition: transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1);
}
.gallery-slide.active .gallery-image-wrapper {
    transform: translateX(0%);
}
.gallery-slide.prev-slide .gallery-image-wrapper {
    transform: translateX(20%);
}
/* Reverse direction for previous navigation */
.gallery-viewport.reverse .gallery-slide {
    transform: translateX(-100%);
}
.gallery-viewport.reverse .gallery-slide.active {
    transform: translateX(0%);
}
.gallery-viewport.reverse .gallery-slide.prev-slide {
    transform: translateX(100%);
}
.gallery-viewport.reverse .gallery-image-wrapper {
    transform: translateX(20%);
}
.gallery-viewport.reverse .gallery-slide.active .gallery-image-wrapper {
    transform: translateX(0%);
}
.gallery-viewport.reverse .gallery-slide.prev-slide .gallery-image-wrapper {
    transform: translateX(-20%);
}
.gallery-image-wrapper img {
    width: 100%;
    height: 120%;
    object-fit: cover;
    position: absolute;
    top: -10%;
    left: 0;
    will-change: transform;
    transform: scale(1.05);
}
</style>
<?php wp_head(); ?>
</head>
<body class="bg-background text-on-background antialiased min-h-screen flex flex-col">

<?php get_template_part( 'template-parts/navbar' ); ?>

<main class="flex-grow">
<?php
// Hero (no CTA for gallery)
get_template_part( 'template-parts/hero', null, array(
    'title'      => $hero_titulo,
    'subtitle'   => $hero_subtitulo,
    'background' => $hero_fondo,
) );
?>

<!-- Intermediate Call to Action -->
<section class="mt-section-gap mb-section-gap text-center rounded-xl p-16 shadow-[0_10px_30px_rgba(186,26,26,0.04)] relative overflow-hidden w-full bg-white">
<div class="absolute -top-24 -left-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
<div class="absolute -bottom-24 -right-24 w-64 h-64 bg-secondary/5 rounded-full blur-3xl"></div>
<div class="relative z-10 max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
<h2 class="font-headline-lg text-headline-lg text-primary mb-4"><?php echo esc_html( $seccion_titulo ); ?></h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl mx-auto mb-8">
	<?php echo nl2br( esc_html( $seccion_desc ) ); ?>
</p>
<a class="bg-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded-lg hover:bg-primary-container transition-all duration-300 shadow-[0_10px_30px_rgba(186,26,26,0.2)] hover:-translate-y-1 inline-flex items-center gap-2 mx-auto" href="<?php echo esc_url( $btn_link ); ?>">
	<?php echo esc_html( $btn_texto ); ?>
	<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">arrow_forward</span>
</a>
</div>
</section>

<!-- Filters -->
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-12 mt-12 flex justify-center gap-4 flex-wrap">
<div class="w-full overflow-hidden leading-none mb-8">
<svg class="relative block w-[calc(100%+1.3px)] h-[40px] md:h-[60px]" data-name="Layer 1" preserveAspectRatio="none" viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg">
<path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#fef9f0" opacity="0.5"></path>
</svg>
</div>
<button class="px-6 py-2 rounded-full border border-primary text-primary font-label-md text-label-md bg-surface-container-lowest shadow-[0_10px_30px_rgba(186,26,26,0.04)] hover:-translate-y-1 transition-all duration-300" data-filter="all">Todos</button>
<button class="px-6 py-2 rounded-full border border-surface-variant text-on-surface-variant font-label-md text-label-md bg-surface-container-lowest shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300" data-filter="paisajes">Paisajes</button>
<button class="px-6 py-2 rounded-full border border-surface-variant text-on-surface-variant font-label-md text-label-md bg-surface-container-lowest shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300" data-filter="flora_fauna">Flora y Fauna</button>
<button class="px-6 py-2 rounded-full border border-surface-variant text-on-surface-variant font-label-md text-label-md bg-surface-container-lowest shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:-translate-y-1 transition-all duration-300" data-filter="experiencias">Experiencias</button>
</section>

<!-- Cinematic Gallery Section -->
<section class="max-w-[1600px] mx-auto px-margin-mobile md:px-margin-desktop mb-64">
<div class="relative w-full h-[600px] md:h-[800px] rounded-2xl overflow-hidden shadow-2xl bg-inverse-surface group">
<!-- Main Image Viewport -->
<div class="gallery-viewport" id="gallery-viewport">
<?php foreach ( $imagenes as $index => $item ) : ?>
	<div class="gallery-slide <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>" data-category="<?php echo esc_attr( $item['categoria'] ); ?>">
		<div class="gallery-image-wrapper">
			<img alt="<?php echo esc_attr( $item['titulo'] ); ?>" src="<?php echo esc_url( $item['imagen'] ); ?>" style="transform: translateY(0%) scale(1.05);">
		</div>
	</div>
<?php endforeach; ?>
</div>
<!-- Bottom overlay gradient for UI legibility -->
<div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/80 via-black/40 to-transparent pointer-events-none z-10"></div>
<!-- Controls container -->
<div class="absolute bottom-8 left-8 right-8 flex flex-col md:flex-row items-center justify-between z-20 gap-6">
<!-- Left: Arrows -->
<div class="flex gap-4">
<button class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300 group/btn" id="gallery-prev">
<span class="material-symbols-outlined group-hover/btn:-translate-x-1 transition-transform">arrow_back</span>
</button>
<button class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300 group/btn" id="gallery-next">
<span class="material-symbols-outlined group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
</button>
</div>
<!-- Center: Index -->
<div class="text-white font-label-md text-label-md tracking-[0.2em] opacity-80 hidden md:block" id="gallery-counter">01 — <?php echo str_pad( count($imagenes), 2, '0', STR_PAD_LEFT ); ?></div>
<!-- Right: Thumbnails -->
<div class="flex gap-3 overflow-x-auto max-w-full pb-2 md:pb-0 scrollbar-hide" id="gallery-thumbnails">
<?php foreach ( $imagenes as $index => $item ) : ?>
	<button class="gallery-thumb shrink-0 w-24 h-16 rounded-lg overflow-hidden border-2 focus:outline-none transition-all duration-300 <?php echo $index === 0 ? 'border-white opacity-100' : 'border-transparent opacity-60'; ?>" data-index="<?php echo $index; ?>" data-category="<?php echo esc_attr( $item['categoria'] ); ?>">
		<img alt="<?php echo esc_attr( $item['titulo'] ); ?>" class="w-full h-full object-cover" src="<?php echo esc_url( $item['imagen'] ); ?>">
	</button>
<?php endforeach; ?>
</div>
</div>
<div class="absolute top-8 left-8 z-20">
<span class="text-white font-headline-md text-headline-md drop-shadow-md" id="gallery-title"><?php echo esc_html( $imagenes[0]['titulo'] ); ?></span>
</div>
</div>
</section>
</main>

<?php get_template_part( 'template-parts/footer-main' ); ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const galleryImages = <?php echo json_encode( $js_slides ); ?>;

        let currentIndex = 0;
        let isAnimating = false;
        
        const galleryViewport = document.getElementById("gallery-viewport");
        const slides = Array.from(document.querySelectorAll(".gallery-slide"));
        const galleryTitle = document.getElementById("gallery-title");
        const galleryCounter = document.getElementById("gallery-counter");
        const btnPrev = document.getElementById("gallery-prev");
        const btnNext = document.getElementById("gallery-next");
        const thumbnails = Array.from(document.querySelectorAll(".gallery-thumb"));
        const galleryImagesEls = document.querySelectorAll(".gallery-image-wrapper img");

        // Filter functionality
        const filterButtons = document.querySelectorAll("[data-filter]");
        let currentFilter = "all";

        function getVisibleSlides() {
            return slides.filter(slide => currentFilter === "all" || slide.getAttribute("data-category") === currentFilter);
        }

        function getVisibleThumbnails() {
            return thumbnails.filter(thumb => currentFilter === "all" || thumb.getAttribute("data-category") === currentFilter);
        }

        filterButtons.forEach(btn => {
            btn.addEventListener("click", function() {
                const filter = this.getAttribute("data-filter");
                currentFilter = filter;
                
                // Update filter button styling
                filterButtons.forEach(b => {
                    b.classList.remove("border-primary", "text-primary");
                    b.classList.add("border-surface-variant", "text-on-surface-variant");
                });
                this.classList.remove("border-surface-variant", "text-on-surface-variant");
                this.classList.add("border-primary", "text-primary");

                // Toggle visibility
                slides.forEach(slide => {
                    const category = slide.getAttribute("data-category");
                    if (filter === "all" || category === filter) {
                        slide.style.display = "";
                    } else {
                        slide.style.display = "none";
                        slide.classList.remove("active", "prev-slide");
                    }
                });

                thumbnails.forEach(thumb => {
                    const category = thumb.getAttribute("data-category");
                    if (filter === "all" || category === filter) {
                        thumb.style.display = "";
                    } else {
                        thumb.style.display = "none";
                    }
                });

                const visibleSlides = getVisibleSlides();
                if (visibleSlides.length > 0) {
                    currentIndex = 0;
                    
                    // Reset classes on visible slides
                    slides.forEach(s => s.classList.remove("active", "prev-slide"));
                    visibleSlides[0].classList.add("active");

                    // Update title
                    const globalIdx = slides.indexOf(visibleSlides[0]);
                    const originalData = galleryImages[globalIdx];
                    galleryTitle.textContent = originalData.title;

                    // Update counter
                    galleryCounter.textContent = `01 — ${visibleSlides.length.toString().padStart(2, '0')}`;

                    // Update thumbnails
                    const visibleThumbs = getVisibleThumbnails();
                    thumbnails.forEach(t => {
                        t.classList.remove("border-white", "opacity-100");
                        t.classList.add("border-transparent", "opacity-60");
                    });
                    if (visibleThumbs.length > 0) {
                        visibleThumbs[0].classList.remove("border-transparent", "opacity-60");
                        visibleThumbs[0].classList.add("border-white", "opacity-100");
                    }
                }
            });
        });

        function updateParallax() {
            if (!galleryViewport) return;
            const rect = galleryViewport.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            
            if (rect.top <= windowHeight && rect.bottom >= 0) {
                const scrollProgress = 1 - ((rect.bottom) / (windowHeight + rect.height));
                const yOffset = (scrollProgress - 0.5) * 15; 
                
                galleryImagesEls.forEach(img => {
                    img.style.transform = `translateY(${yOffset}%) scale(1.05)`;
                });
            }
        }

        window.addEventListener("scroll", () => {
            requestAnimationFrame(updateParallax);
        });
        updateParallax();

        function updateGallery(newVisibleIndex, direction) {
            if (isAnimating) return;
            isAnimating = true;

            const visibleSlides = getVisibleSlides();
            const visibleThumbs = getVisibleThumbnails();
            
            const currentVisibleSlide = visibleSlides[currentIndex];
            const nextVisibleSlide = visibleSlides[newVisibleIndex];

            // Toggle reverse animation class
            if (direction === 'prev') {
                galleryViewport.classList.add('reverse');
            } else {
                galleryViewport.classList.remove('reverse');
            }

            // Execute slider animation
            nextVisibleSlide.classList.add('active');
            currentVisibleSlide.classList.remove('active');
            currentVisibleSlide.classList.add('prev-slide');

            // Find global index to access original data
            const nextGlobalIdx = slides.indexOf(nextVisibleSlide);
            const data = galleryImages[nextGlobalIdx];

            setTimeout(() => {
                galleryTitle.textContent = data.title;
                const countStr = (newVisibleIndex + 1).toString().padStart(2, '0');
                const totalStr = visibleSlides.length.toString().padStart(2, '0');
                galleryCounter.textContent = `${countStr} — ${totalStr}`;
            }, 400);

            setTimeout(() => {
                currentVisibleSlide.classList.remove('prev-slide');
                isAnimating = false;
            }, 800);

            currentIndex = newVisibleIndex;
            
            // Sync Thumbnails
            thumbnails.forEach(t => {
                t.classList.remove("border-white", "opacity-100");
                t.classList.add("border-transparent", "opacity-60");
            });
            const activeThumb = visibleThumbs[currentIndex];
            if (activeThumb) {
                activeThumb.classList.remove("border-transparent", "opacity-60");
                activeThumb.classList.add("border-white", "opacity-100");
            }
        }

        btnPrev.addEventListener("click", () => {
            const visibleSlides = getVisibleSlides();
            let newIdx = currentIndex - 1;
            if (newIdx < 0) newIdx = visibleSlides.length - 1;
            updateGallery(newIdx, 'prev');
        });

        btnNext.addEventListener("click", () => {
            const visibleSlides = getVisibleSlides();
            let newIdx = currentIndex + 1;
            if (newIdx >= visibleSlides.length) newIdx = 0;
            updateGallery(newIdx, 'next');
        });

        thumbnails.forEach((thumb) => {
            thumb.addEventListener("click", function () {
                const visibleSlides = getVisibleSlides();
                const visibleThumbs = getVisibleThumbnails();
                
                const vIdx = visibleThumbs.indexOf(this);
                if (vIdx === -1 || vIdx === currentIndex) return;
                
                const direction = vIdx > currentIndex ? 'next' : 'prev';
                updateGallery(vIdx, direction);
            });
        });
    });
</script>
<?php wp_footer(); ?>
</body></html>
