<?php

/**
 * Componente: Hero editorial + carruseles
 */

$hoy = date('Ymd');


$query_destacado = new WP_Query(array(
    'post_type'      => 'evento_agenda',
    'posts_per_page' => 1,
    'meta_key'       => 'fecha_evento',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
    'meta_query'     => array(
        array(
            'key'     => 'fecha_evento',
            'value'   => $hoy,
            'compare' => '>=',
            'type'    => 'DATE'
        )
    )
));

if (!$query_destacado->have_posts()) {
    $query_destacado = new WP_Query(array(
        'post_type'      => array('capacitacion', 'post'),
        'posts_per_page' => 1,
    ));
}

$destacado_titulo = 'Agenda y Actividades SEU';
$destacado_meta   = 'Consultá el cronograma vigente';
$destacado_link   = home_url('/agendas');
$destacado_img    = '';

if ($query_destacado->have_posts()) {
    $query_destacado->the_post();
    $destacado_titulo = get_the_title();
    $destacado_link   = get_permalink();
    $destacado_img    = get_the_post_thumbnail_url(get_the_ID(), 'large');

    $fecha_raw = get_field('fecha_evento');
    $hora      = get_field('hora_evento');
    if ($fecha_raw) {
        $destacado_meta = date_i18n('j \d\e M', strtotime($fecha_raw)) . ($hora ? ', ' . $hora : '');
    } else {
        $destacado_meta = get_the_date('j \d\e F, Y');
    }
    wp_reset_postdata();
}
?>

<section class="overflow-hidden bg-seu text-white">

    <div class="relative flex min-h-screen flex-col justify-between bg-seu">

        <div class="relative flex flex-1 flex-col  justify-end px-6 py-8 sm:px-10 lg:px-14 lg:py-10 min-h-[70vh]">


            <video
                class="absolute inset-0 z-0 h-full w-full object-cover"
                poster="https://www.unsl.edu.ar/assets/imagenes/poster.webp"
                muted
                loop
                autoplay
                playsinline
                preload="metadata"
                aria-label="Video de presentación institucional"
                fetchpriority="high">
                <source src="https://www.unsl.edu.ar/assets/videos/video-4-mb.mp4" media="(max-width: 768px)" type="video/mp4">
                <source src="https://www.unsl.edu.ar/assets/videos/video-4.mp4" media="(min-width: 769px)" type="video/mp4">
            </video>


            <div class="absolute inset-0 z-10 bg-gradient-to-r from-black/75 via-black/35 to-black/65" aria-hidden="true"></div>
            <div class="absolute inset-0 z-10 bg-gradient-to-t from-black/60 via-transparent to-black/30" aria-hidden="true"></div>


            <div class="relative max-w-7xl mx-auto w-full z-20 my-2 flex flex-col justify-between gap-10 lg:flex-row lg:items-end py-3">

                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="group w-full max-w-md">
                    <label for="hero-busqueda" class="mb-3 block text-xs font-semibold uppercase tracking-[0.22em] text-white/75">
                        Buscador
                    </label>
                    <div class="flex items-center rounded border border-white/25 bg-black/35 p-1.5 shadow-2xl backdrop-blur-md transition focus-within:border-white/70 focus-within:bg-black/55">
                        <span class="material-symbols-outlined ml-3 text-[22px] text-white/75" aria-hidden="true">search</span>
                        <input
                            id="hero-busqueda"
                            type="search"
                            name="s"
                            value="<?php echo esc_attr(get_search_query()); ?>"
                            placeholder="¿Qué estás buscando?"
                            autocomplete="off"
                            class="min-w-0 flex-1 bg-transparent px-3 py-2.5 text-base text-white outline-none placeholder:text-white/60">
                        <button type="submit" class="flex size-11 shrink-0 items-center justify-center rounded bg-white text-neutral-950 transition hover:bg-seu hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-black" aria-label="Buscar">
                            <span class="material-symbols-outlined text-[21px]" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </form>

                <div class="flex flex-col items-start gap-8 lg:items-end lg:text-right">
                    <nav aria-label="Accesos rápidos" class="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-neutral-200 lg:flex-col lg:gap-y-2.5">
                        <a href="#noticias" class="transition hover:text-white">Noticias</a>
                        <a href="<?php echo home_url('/capacitaciones'); ?>" class="transition hover:text-white">Formación</a>
                        <a href="<?php echo home_url('/agendas'); ?>" class="transition hover:text-white">Agendas</a>
                        <a href="<?php echo home_url('/centro-cultural'); ?>" class="transition hover:text-white">Centro Cultural</a>
                    </nav>

                    <a href="#noticias" class="group inline-flex items-center gap-3 text-sm font-medium text-white transition hover:text-seu">
                        <span>Explorá novedades</span>
                        <span class="flex size-9 items-center justify-center rounded bg-white text-neutral-950 transition group-hover:bg-seu group-hover:text-white">
                            <span class="material-symbols-outlined text-[18px]">south_east</span>
                        </span>
                    </a>
                </div>

            </div>
        </div>

        
    </div>





</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const swipersSecciones = document.querySelectorAll('.swiper-seccion');
        if (swipersSecciones.length === 0) return;

        swipersSecciones.forEach(container => {
            const btnNext = container.querySelector('.swiper-button-next');
            const btnPrev = container.querySelector('.swiper-button-prev');

            new Swiper(container, {
                slidesPerView: 'auto',
                spaceBetween: 24,
                grabCursor: true,
                navigation: {
                    nextEl: btnNext,
                    prevEl: btnPrev,
                },
            });
        });
    });
</script>