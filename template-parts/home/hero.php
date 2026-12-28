<?php
/**
 * Componente: Hero Institucional Cinematográfico — SEU UNSL
 * Video institucional a pantalla ancha con velo de alto contraste (WCAG AAA),
 * control accesible de pausa/reproducción, buscador destacado, tarjeta "En portada"
 * y franja inferior de 4 pilares institucionales.
 */

$hoy = current_time('Ymd');

$type_labels = array(
    'evento_agenda' => 'Próximo evento',
    'capacitacion'  => 'Capacitación',
    'diplomatura'   => 'Diplomatura',
    'post'          => 'Destacado',
);

// Buscar 1 contenido destacado para la tarjeta "En portada"
$destacado = null;

$query_portada = new WP_Query(array(
    'post_type'           => array('evento_agenda', 'capacitacion', 'diplomatura', 'post'),
    'post_status'         => 'publish',
    'posts_per_page'      => 1,
    'ignore_sticky_posts' => true,
    'meta_query'          => array(
        array(
            'key'     => 'destacar_portada',
            'value'   => '1',
            'compare' => '=',
        ),
    ),
));

if (!$query_portada->have_posts()) {
    $query_portada = new WP_Query(array(
        'post_type'      => 'evento_agenda',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'meta_key'       => 'fecha_evento',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'     => 'fecha_evento',
                'value'   => $hoy,
                'compare' => '>=',
                'type'    => 'DATE',
            ),
        ),
    ));
}

if (!$query_portada->have_posts()) {
    $query_portada = new WP_Query(array(
        'post_type'           => array('capacitacion', 'post', 'diplomatura'),
        'post_status'         => 'publish',
        'posts_per_page'      => 1,
        'ignore_sticky_posts' => true,
    ));
}

if ($query_portada->have_posts()) {
    $query_portada->the_post();
    $pid   = get_the_ID();
    $ptype = get_post_type($pid);
    $meta  = '';
    $extra = '';

    if (function_exists('get_field')) {
        if ($ptype === 'evento_agenda') {
            $fecha_raw = get_field('fecha_evento', $pid);
            $hora      = get_field('hora_evento', $pid);
            $lugar     = get_field('lugar_evento', $pid);
            if ($fecha_raw) {
                $meta = date_i18n('j \d\e F', strtotime($fecha_raw)) . ($hora ? ' · ' . $hora : '');
            }
            if ($lugar) {
                $extra = $lugar;
            }
        } elseif ($ptype === 'capacitacion') {
            $inicio = get_field('fecha_inicio', $pid);
            $sede   = get_field('sede', $pid);
            if ($inicio) {
                $meta = 'Inicio: ' . $inicio;
            }
            if ($sede) {
                $extra = $sede;
            }
        }
    }

    if (empty($meta)) {
        $meta = get_the_date('j \d\e F, Y', $pid);
    }

    $destacado = array(
        'badge' => isset($type_labels[$ptype]) ? $type_labels[$ptype] : 'En portada',
        'title' => get_the_title($pid),
        'url'   => get_permalink($pid),
        'meta'  => $meta,
        'extra' => $extra,
    );
    wp_reset_postdata();
} else {
    $destacado = array(
        'badge' => 'Agenda SEU',
        'title' => 'Consultá el cronograma de actividades y convocatorias vigentes',
        'url'   => home_url('/agenda-eventos'),
        'meta'  => 'Universidad Nacional de San Luis',
        'extra' => 'Edificio Rectorado · San Luis',
    );
}

$pilares_hero = array(
    array(
        'numero' => '01',
        'titulo' => 'Formación abierta',
        'desc'   => 'Capacitaciones, cursos y diplomaturas',
        'url'    => home_url('/capacitaciones'),
        'icono'  => 'school',
    ),
    array(
        'numero' => '02',
        'titulo' => 'Proyectos y programas',
        'desc'   => 'Convocatorias PEII, PEIS y PED',
        'url'    => home_url('/proyectos'),
        'icono'  => 'hub',
    ),
    array(
        'numero' => '03',
        'titulo' => 'Agenda SEU',
        'desc'   => 'Eventos culturales e institucionales',
        'url'    => home_url('/agenda-eventos'),
        'icono'  => 'calendar_month',
    ),
    array(
        'numero' => '04',
        'titulo' => 'Centro Cultural',
        'desc'   => 'Auditorio, microcine y reservas',
        'url'    => home_url('/centro-cultural'),
        'icono'  => 'account_balance',
    ),
);
?>

<section aria-labelledby="hero-titulo" class="relative bg-ink text-white">

    <!-- Escenario principal con video institucional -->
    <div class="dark-surface relative flex min-h-[34rem] items-end overflow-hidden bg-ink lg:min-h-[40rem]">

        <!-- Video de presentación institucional -->
        <video
            id="hero-video"
            class="absolute inset-0 z-0 h-full w-full object-cover"
            poster="https://www.unsl.edu.ar/assets/imagenes/poster.webp"
            muted
            loop
            autoplay
            playsinline
            preload="metadata"
            aria-hidden="true">
            <source src="https://www.unsl.edu.ar/assets/videos/video-4-mb.mp4" media="(max-width: 768px)" type="video/mp4">
            <source src="https://www.unsl.edu.ar/assets/videos/video-4.mp4" media="(min-width: 769px)" type="video/mp4">
        </video>

        <div class="absolute inset-0 z-10 bg-gradient-to-r from-[#0c0c0f]/95 via-[#0c0c0f]/75 to-[#0c0c0f]/45" aria-hidden="true"></div>
        <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#0c0c0f]/90 via-[#0c0c0f]/25 to-[#0c0c0f]/40" aria-hidden="true"></div>

        <div class="absolute right-4 top-4 z-30 sm:right-6 sm:top-6 lg:right-8">
            <button
                type="button"
                id="hero-video-toggle"
                class="inline-flex items-center gap-2 rounded-sm border border-white/25 bg-[#0c0c0f]/75 px-3 py-2 text-xs font-bold text-white backdrop-blur-sm transition-colors hover:border-white hover:bg-ink"
                aria-pressed="false"
                aria-label="Pausar video institucional de fondo">
                <span class="material-symbols-outlined text-[16px]" id="hero-video-icon" aria-hidden="true">pause</span>
                <span class="hidden sm:inline" id="hero-video-label">Pausar video</span>
            </button>
        </div>

        <div class="relative z-20 mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid grid-cols-1 items-end gap-10 lg:grid-cols-12 lg:gap-12">

                <div class="lg:col-span-8">

             

                    <h1 id="hero-titulo" class="mt-4 max-w-3xl font-sans text-4xl font-bold leading-[1.06] tracking-[-0.02em] text-white sm:text-5xl lg:text-[3.5rem]">
                        La universidad pública en diálogo con la comunidad
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-neutral-200 sm:text-lg">
                        Impulsamos proyectos territoriales, formación abierta, agenda cultural y políticas de inclusión desde la Universidad Nacional de San Luis.
                    </p>

                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="mt-8 max-w-2xl">
                        <label for="hero-busqueda" class="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-neutral-200">
                            Buscador del portal
                        </label>
                        <div class="flex flex-col gap-2 sm:flex-row sm:gap-0 sm:overflow-hidden sm:rounded-sm sm:shadow-2xl">
                            <div class="flex flex-1 items-center rounded-sm bg-white px-3.5 focus-within:ring-2 focus-within:ring-inset focus-within:ring-seu sm:rounded-none">
                                <span class="material-symbols-outlined shrink-0 text-[22px] text-[#52525b]" aria-hidden="true">search</span>
                                <input
                                    id="hero-busqueda"
                                    type="search"
                                    name="s"
                                    value="<?php echo esc_attr(get_search_query()); ?>"
                                    placeholder="Buscá cursos, diplomaturas, proyectos, noticias o eventos..."
                                    autocomplete="off"
                                    class="w-full min-w-0 bg-transparent px-3 py-3.5 text-base font-normal text-ink outline-none placeholder:text-[#57575e]">
                            </div>
                            <button
                                type="submit"
                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-sm bg-seu px-7 py-3.5 text-sm font-bold uppercase tracking-wider text-white transition-colors hover:bg-seu-dark sm:rounded-none">
                                <span>Buscar</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    <!-- Sugerencias rápidas que disparan búsqueda real o llevan a secciones clave -->
                    <nav aria-label="Búsquedas y accesos frecuentes" class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                        <span class="mr-1 font-bold uppercase tracking-wider text-neutral-300">Accesos:</span>
                        <a href="<?php echo esc_url(home_url('/diplomaturas')); ?>" class="rounded-sm border border-white/25 bg-black/35 px-3 py-1.5 font-bold text-white backdrop-blur-sm transition-colors hover:border-seu hover:bg-seu">
                            Diplomaturas
                        </a>
                        <a href="<?php echo esc_url(home_url('/capacitaciones')); ?>" class="rounded-sm border border-white/25 bg-black/35 px-3 py-1.5 font-bold text-white backdrop-blur-sm transition-colors hover:border-seu hover:bg-seu">
                            Capacitaciones
                        </a>
                        <a href="<?php echo esc_url(home_url('/convocatorias')); ?>" class="rounded-sm border border-white/25 bg-black/35 px-3 py-1.5 font-bold text-white backdrop-blur-sm transition-colors hover:border-seu hover:bg-seu">
                            Convocatorias
                        </a>
                        <a href="<?php echo esc_url(home_url('/becas-y-pasantias')); ?>" class="rounded-sm border border-white/25 bg-black/35 px-3 py-1.5 font-bold text-white backdrop-blur-sm transition-colors hover:border-seu hover:bg-seu">
                            Becas y pasantías
                        </a>
                    </nav>

                </div>

                <!-- Columna derecha (4 cols): Tarjeta compacta "En portada" -->
                <div class="lg:col-span-4">
                    <aside aria-label="Destacado en portada" class="group relative overflow-hidden rounded-sm border border-white/15 border-t-[3px] border-t-seu bg-[#111113]/90 p-6 backdrop-blur-md transition-colors hover:border-white/30">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="bg-seu px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white">
                                <?php echo esc_html($destacado['badge']); ?>
                            </span>
                            <span class="font-bold text-neutral-300">
                                <?php echo esc_html($destacado['meta']); ?>
                            </span>
                        </div>

                        <h2 class="mt-4 font-sans text-xl font-bold leading-snug text-white">
                            <a href="<?php echo esc_url($destacado['url']); ?>" class="after:absolute after:inset-0 hover:underline decoration-white/60 underline-offset-4">
                                <?php echo esc_html($destacado['title']); ?>
                            </a>
                        </h2>

                        <?php if (!empty($destacado['extra'])) : ?>
                            <p class="mt-2 flex items-center gap-1.5 text-xs font-bold text-neutral-300">
                                <span class="material-symbols-outlined text-[15px] text-neutral-400" aria-hidden="true">location_on</span>
                                <span class="truncate"><?php echo esc_html($destacado['extra']); ?></span>
                            </p>
                        <?php endif; ?>

                        <div class="mt-5 flex items-center justify-between border-t border-white/15 pt-4 text-xs font-bold uppercase tracking-wider text-white">
                            <span>Ver detalle</span>
                            <span class="material-symbols-outlined text-[17px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                        </div>
                    </aside>
                </div>

            </div>
        </div>
    </div>

    <nav aria-label="Áreas principales de la Secretaría" class="border-b border-neutral-200 bg-paper text-ink">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid text-center grid-cols-1 divide-y divide-neutral-200 sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                <?php foreach ($pilares_hero as $pilar) : ?>
                    <a
                        href="<?php echo esc_url($pilar['url']); ?>"
                        class="group relative flex items-start justify-center gap-4 py-5 transition-colors hover:bg-white sm:px-5 sm:py-6 first:sm:pl-0 last:sm:pr-0 lg:px-6 lg:first:pl-0 lg:last:pr-0">
                        <span class="pointer-events-none absolute inset-x-0 top-0 h-[3px] origin-left scale-x-0 bg-seu transition-transform duration-300 group-hover:scale-x-100 group-focus-visible:scale-x-100" aria-hidden="true"></span>

                        <div class="min-w-0">
                            <div class="flex justify-center items-center gap-2 text-xs font-bold text-seu">
                                <span class="material-symbols-outlined text-[36px]" aria-hidden="true"><?php echo esc_html($pilar['icono']); ?></span>
                            </div>
                            <span class="mt-1.5 block text-base font-bold text-ink transition-colors group-hover:text-seu">
                                <?php echo esc_html($pilar['titulo']); ?>
                            </span>
                            <span class="mt-0.5 block text-xs leading-snug text-[#52525b]">
                                <?php echo esc_html($pilar['desc']); ?>
                            </span>
                        </div>

                        
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>

</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('hero-video');
        const toggleBtn = document.getElementById('hero-video-toggle');
        const icon = document.getElementById('hero-video-icon');
        const label = document.getElementById('hero-video-label');

        if (!video || !toggleBtn) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function syncButtonState(isPaused) {
            toggleBtn.setAttribute('aria-pressed', String(isPaused));
            toggleBtn.setAttribute('aria-label', isPaused ? 'Reproducir video institucional de fondo' : 'Pausar video institucional de fondo');
            if (icon) icon.textContent = isPaused ? 'play_arrow' : 'pause';
            if (label) label.textContent = isPaused ? 'Reproducir video' : 'Pausar video';
        }

        if (prefersReducedMotion) {
            video.pause();
            syncButtonState(true);
        } else {
            syncButtonState(video.paused);
        }

        toggleBtn.addEventListener('click', function() {
            if (video.paused) {
                video.play().then(() => syncButtonState(false)).catch(() => syncButtonState(true));
            } else {
                video.pause();
                syncButtonState(true);
            }
        });
    });
</script>
