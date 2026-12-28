<?php

/**
 * Componente: Agenda SEU + Vitrina Minimalista del Centro Cultural UNSL
 * Swiper exterior para desplazarse entre salas + Swiper interior (nested) para fotos de cada sala.
 */

$hoy     = current_time('Ymd');
$img_dir = get_template_directory_uri() . '/images/espacios/';

$query_agenda = new WP_Query(array(
    'post_type'      => 'evento_agenda',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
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

$eventos             = array();
$count_cultural      = 0;
$count_institucional = 0;

if ($query_agenda->have_posts()) {
    while ($query_agenda->have_posts()) {
        $query_agenda->the_post();
        $post_id    = get_the_ID();
        $terms      = wp_get_post_terms($post_id, 'tipo_agenda');
        $slugs      = array();
        $tipo_label = 'Agenda';

        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $t) {
                $slugs[] = $t->slug;
            }
            $tipo_label = $terms[0]->name;
        }

        if (in_array('cultural', $slugs, true)) {
            $count_cultural++;
        }
        if (in_array('institucional', $slugs, true)) {
            $count_institucional++;
        }

        $fecha_raw = function_exists('get_field') ? get_field('fecha_evento', $post_id) : '';
        $hora      = function_exists('get_field') ? get_field('hora_evento', $post_id) : '';
        $lugar     = function_exists('get_field') ? get_field('lugar_evento', $post_id) : '';
        $dia       = '—';
        $mes       = '';
        $iso_date  = get_the_date('c');

        if ($fecha_raw) {
            $ts = strtotime($fecha_raw);
            if ($ts) {
                $dia      = date_i18n('j', $ts);
                $mes      = date_i18n('M', $ts);
                $iso_date = date('Y-m-d', $ts);
            }
        }

        $eventos[] = array(
            'title'      => get_the_title(),
            'url'        => get_permalink(),
            'dia'        => $dia,
            'mes'        => $mes,
            'iso'        => $iso_date,
            'hora'       => $hora,
            'lugar'      => $lugar,
            'slugs'      => implode(' ', $slugs),
            'tipo_label' => $tipo_label,
        );
    }
    wp_reset_postdata();
}

$count_total = count($eventos);

// Espacios sincronizados con page-centro-cultural.php (versión resumida y minimalista)
$espacios_cc = array(
    array(
        'id'        => 'auditorio',
        'titulo'    => 'Auditorio Mauricio López',
        'subtitulo' => 'Sala principal · 430 butacas',
        'resumen'   => 'Principal sala de espectáculos, actos académicos, conciertos y congresos de la UNSL.',
        'url'       => home_url('/centro-cultural#auditorio'),
        'imagenes'  => array(
            array('src' => $img_dir . 'AML0.jpg', 'alt' => 'Auditorio Mauricio López — Vista general'),
            array('src' => $img_dir . 'AML1.jpg', 'alt' => 'Auditorio Mauricio López — Escenario'),
            array('src' => $img_dir . 'AML2.jpg', 'alt' => 'Auditorio Mauricio López — Platea y butacas'),
            array('src' => $img_dir . 'AML3.jpg', 'alt' => 'Auditorio Mauricio López — Panorámica interior'),
        ),
        'specs'     => array(
            array('label' => 'Capacidad',    'valor' => '430 butacas numeradas'),
            array('label' => 'Escenario',    'valor' => '12 × 6 × 5 m · Aro Magnético'),
            array('label' => 'Equipamiento', 'valor' => 'Climatización, audio, luces, pantalla gigante y camarines'),
        ),
    ),
    array(
        'id'        => 'microcine',
        'titulo'    => 'Microcine UNSL',
        'subtitulo' => 'Proyecciones y conferencias · 75 personas',
        'resumen'   => 'Espacio versátil de formato íntimo para ciclos de cine, charlas y encuentros audiovisuales.',
        'url'       => home_url('/centro-cultural#microcine'),
        'imagenes'  => array(
            array('src' => $img_dir . 'microcine.jpg', 'alt' => 'Microcine UNSL'),
        ),
        'specs'     => array(
            array('label' => 'Capacidad',    'valor' => '75 personas (sillas movibles)'),
            array('label' => 'Proyección',   'valor' => 'Sistema audiovisual de alta definición'),
            array('label' => 'Equipamiento', 'valor' => 'Ambiente climatizado, sonido e iluminación escénica'),
        ),
    ),
    array(
        'id'        => 'sala-exposiciones',
        'titulo'    => 'Sala de Exposiciones',
        'subtitulo' => 'Artes visuales · 14 × 21 m',
        'resumen'   => 'Planta libre modular preparada para muestras pictóricas, fotográficas e instalaciones.',
        'url'       => home_url('/centro-cultural#sala-exposiciones'),
        'imagenes'  => array(
            array('src' => $img_dir . 'Sala_expo1.jpeg', 'alt' => 'Sala de Exposiciones — Vista principal'),
            array('src' => $img_dir . 'Sala_expo2.jpeg', 'alt' => 'Sala de Exposiciones — Módulos'),
            array('src' => $img_dir . 'Sala_expo3.jpeg', 'alt' => 'Sala de Exposiciones — Iluminación'),
            array('src' => $img_dir . 'Sala_expo4.jpeg', 'alt' => 'Sala de Exposiciones — Recorrido interior'),
            array('src' => $img_dir . 'Sala_expo5.jpeg', 'alt' => 'Sala de Exposiciones — Perspectiva general'),
        ),
        'specs'     => array(
            array('label' => 'Dimensiones',  'valor' => '14 × 21 metros de superficie'),
            array('label' => 'Distribución', 'valor' => '5 módulos fijos de 6 m y paneles movibles'),
            array('label' => 'Iluminación',  'valor' => 'Grilla de luces instalada a 3 m de altura'),
        ),
    ),
);

$total_espacios = count($espacios_cc);
?>

<section id="agendas" aria-labelledby="agendas-heading" class="border-t border-neutral-200 bg-white py-16 text-ink sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- PARTE 1: AGENDA SEU -->
        <div class="mb-8 flex flex-col justify-between gap-5 border-b-2 border-ink pb-5 lg:flex-row lg:items-end">
            <div>
                <p class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-[0.16em] text-seu">
                    <span class="h-[2px] w-6 bg-seu" aria-hidden="true"></span>
                    <span>Próximas actividades</span>
                </p>
                <h2 id="agendas-heading" class="mt-2 font-sans text-3xl font-bold tracking-[-0.02em] text-ink sm:text-4xl">
                    Agenda SEU
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div role="group" aria-label="Filtrar eventos por tipo" class="inline-flex rounded-sm border border-neutral-300 bg-paper p-1">
                    <button
                        type="button"
                        data-agenda-filter="all"
                        aria-pressed="true"
                        class="agenda-filter-btn rounded-sm bg-ink px-3.5 py-1.5 text-xs font-bold text-white transition-colors">
                        Todas <span class="ml-1 opacity-75 tabular-nums">(<?php echo esc_html($count_total); ?>)</span>
                    </button>
                    <button
                        type="button"
                        data-agenda-filter="cultural"
                        aria-pressed="false"
                        class="agenda-filter-btn rounded-sm px-3.5 py-1.5 text-xs font-bold text-[#404045] transition-colors hover:text-ink">
                        Cultural <span class="ml-1 opacity-70 tabular-nums">(<?php echo esc_html($count_cultural); ?>)</span>
                    </button>
                    <button
                        type="button"
                        data-agenda-filter="institucional"
                        aria-pressed="false"
                        class="agenda-filter-btn rounded-sm px-3.5 py-1.5 text-xs font-bold text-[#404045] transition-colors hover:text-ink">
                        Institucional <span class="ml-1 opacity-70 tabular-nums">(<?php echo esc_html($count_institucional); ?>)</span>
                    </button>
                </div>

                <button
                    id="btn-onesignal"
                    type="button"
                    class="rounded-sm border border-neutral-300 bg-white px-3.5 py-2 text-xs font-bold text-ink transition-colors hover:border-seu hover:text-seu">
                    Activar alertas
                </button>

                <a
                    href="<?php echo esc_url(home_url('/agenda-eventos')); ?>"
                    class="text-sm font-bold text-seu hover:underline underline-offset-4">
                    Ver calendario →
                </a>
            </div>
        </div>

        <?php if (!empty($eventos)) : ?>
            <div id="agenda-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <?php foreach ($eventos as $ev) : ?>
                    <article
                        data-agenda-types="<?php echo esc_attr($ev['slugs']); ?>"
                        class="agenda-card group relative flex items-center gap-4 rounded-sm border border-neutral-200 bg-paper/60 p-4 transition-colors hover:border-seu hover:bg-white sm:gap-5 sm:p-5">

                        <time datetime="<?php echo esc_attr($ev['iso']); ?>" class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-sm bg-ink text-center text-white transition-colors group-hover:bg-seu">
                            <span class="font-sans text-2xl font-bold leading-none tabular-nums"><?php echo esc_html($ev['dia']); ?></span>
                            <span class="mt-1 text-[10px] font-bold uppercase tracking-wider text-neutral-300 group-hover:text-white"><?php echo esc_html($ev['mes']); ?></span>
                        </time>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                                <span class="text-seu"><?php echo esc_html($ev['tipo_label']); ?></span>
                                <?php if ($ev['hora']) : ?>
                                    <span class="text-neutral-300" aria-hidden="true">·</span>
                                    <span class="text-[#52525b]"><?php echo esc_html($ev['hora']); ?></span>
                                <?php endif; ?>
                            </div>

                            <h3 class="mt-1 font-sans text-base font-bold leading-snug text-ink transition-colors group-hover:text-seu line-clamp-2">
                                <a href="<?php echo esc_url($ev['url']); ?>" class="after:absolute after:inset-0">
                                    <?php echo esc_html($ev['title']); ?>
                                </a>
                            </h3>

                            <?php if ($ev['lugar']) : ?>
                                <p class="mt-1 truncate text-xs text-[#52525b]">
                                    <?php echo esc_html($ev['lugar']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div id="agenda-empty-filter" hidden class="rounded-sm border border-neutral-200 bg-paper p-6 text-sm text-[#52525b]">
                No hay eventos próximos programados en esta categoría.
            </div>
        <?php else : ?>
            <div class="flex flex-col items-start justify-between gap-4 rounded-sm border border-neutral-200 bg-paper p-6 sm:flex-row sm:items-center">
                <p class="text-sm font-bold text-ink">No hay eventos próximos cargados en este momento.</p>
                <a href="<?php echo esc_url(home_url('/agenda-eventos')); ?>" class="shrink-0 text-sm font-bold text-seu hover:underline">
                    Ver agenda general →
                </a>
            </div>
        <?php endif; ?>

        <!-- PARTE 2: CENTRO CULTURAL UNSL — SWIPER DE ESPACIOS (MINIMALISTA) -->
        <aside id="reservas" aria-labelledby="centro-cultural-heading" class="dark-surface mt-14 overflow-hidden rounded-sm bg-ink text-white">

            <!-- Cabecera limpia + controles del Swiper exterior de salas -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/15 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-neutral-400">
                        Centro Cultural UNSL
                    </p>
                    <h3 id="centro-cultural-heading" class="mt-0.5 font-sans text-xl font-bold tracking-tight text-white sm:text-2xl">
                        Espacios y reservas
                    </h3>
                </div>

                <div class="flex items-center gap-3">
                    <span id="cc-space-counter" class="text-xs font-bold tabular-nums text-neutral-300" aria-live="polite">
                        01 / <?php echo esc_html(str_pad((string) $total_espacios, 2, '0', STR_PAD_LEFT)); ?>
                    </span>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            id="cc-space-prev"
                            class="flex size-9 items-center justify-center rounded-sm border border-white/25 text-white transition-colors hover:border-seu hover:bg-seu"
                            aria-label="Espacio anterior">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                        </button>
                        <button
                            type="button"
                            id="cc-space-next"
                            class="flex size-9 items-center justify-center rounded-sm border border-white/25 text-white transition-colors hover:border-seu hover:bg-seu"
                            aria-label="Siguiente espacio">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Swiper exterior: desplaza cada espacio completo hacia izquierda/derecha -->
            <div class="swiper cc-espacios-outer-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($espacios_cc as $esp) :
                        $total_imgs = count($esp['imagenes']);
                    ?>
                        <div class="swiper-slide">
                            <div class="grid grid-cols-1 lg:grid-cols-12">

                                <!-- Swiper interior de fotografías de la sala (7 cols) -->
                                <div class="cc-inner-wrap relative bg-black lg:col-span-7">
                                    <div class="swiper cc-fotos-inner-swiper aspect-[16/10] w-full">
                                        <div class="swiper-wrapper">
                                            <?php foreach ($esp['imagenes'] as $img) : ?>
                                                <div class="swiper-slide h-full w-full">
                                                    <img
                                                        src="<?php echo esc_url($img['src']); ?>"
                                                        alt="<?php echo esc_attr($img['alt']); ?>"
                                                        loading="lazy"
                                                        class="h-full w-full object-cover">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <?php if ($total_imgs > 1) : ?>
                                        <!-- Controles minimalistas de fotos -->
                                        <div class="flex items-center justify-between border-t border-white/10 bg-[#141418] px-5 py-2.5 text-xs">
                                            <span class="cc-inner-counter font-bold tabular-nums text-neutral-300">
                                                Foto 1 de <?php echo esc_html($total_imgs); ?>
                                            </span>
                                            <div class="flex items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    class="cc-inner-prev flex size-7 items-center justify-center rounded-sm border border-white/20 text-white transition-colors hover:border-white hover:bg-white hover:text-ink"
                                                    aria-label="Foto anterior de <?php echo esc_attr($esp['titulo']); ?>">
                                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">west</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    class="cc-inner-next flex size-7 items-center justify-center rounded-sm border border-white/20 text-white transition-colors hover:border-white hover:bg-white hover:text-ink"
                                                    aria-label="Siguiente foto de <?php echo esc_attr($esp['titulo']); ?>">
                                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">east</span>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>


                                <div class="flex flex-col justify-between border-t border-white/10 bg-[#16161b] p-6 sm:p-8 lg:col-span-5 lg:border-l lg:border-t-0">
                                    <div>

                                        <h4 class="mt-2 font-sans text-2xl font-bold tracking-tight text-white">
                                            <a href="<?php echo esc_url($esp['url']); ?>" class="hover:underline underline-offset-4">
                                                <?php echo esc_html($esp['titulo']); ?>
                                            </a>
                                        </h4>
                                        <p class="mt-2.5 text-sm leading-relaxed text-neutral-300">
                                            <?php echo esc_html($esp['resumen']); ?>
                                        </p>

                                        <dl class="mt-6 divide-y divide-white/10 border-y border-white/10 text-sm">
                                            <?php foreach ($esp['specs'] as $spec) : ?>
                                                <div class="py-3">
                                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">
                                                        <?php echo esc_html($spec['label']); ?>
                                                    </dt>
                                                    <dd class="mt-0.5 font-bold text-white">
                                                        <?php echo esc_html($spec['valor']); ?>
                                                    </dd>
                                                </div>
                                            <?php endforeach; ?>
                                        </dl>
                                    </div>

                                    <div class="mt-7 flex flex-wrap items-center gap-4">
                                        <a
                                            href="<?php echo esc_url(home_url('/centro-cultural/formulario')); ?>"
                                            class="inline-flex items-center rounded-sm bg-seu px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-seu-light">
                                            Solicitar reserva
                                        </a>
                                        <a
                                            href="<?php echo esc_url($esp['url']); ?>"
                                            class="text-sm font-bold text-neutral-200 underline decoration-white/35 underline-offset-4 transition-colors hover:text-white hover:decoration-white">
                                            Ver espacio y disponibilidad
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Indicador sutil inferior del carrusel de salas -->
            <div class="flex items-center justify-between border-t border-white/10 bg-[#111113] px-6 py-3 sm:px-8">
                <div class="cc-outer-pagination flex items-center gap-2"></div>
                <a
                    href="<?php echo esc_url(home_url('/centro-cultural')); ?>"
                    class="text-xs font-bold uppercase tracking-wider text-neutral-300 transition-colors hover:text-white">
                    Ver todo el Centro Cultural →
                </a>
            </div>

        </aside>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Filtros de Agenda SEU
        const filterBtns = document.querySelectorAll('.agenda-filter-btn');
        const cards = document.querySelectorAll('.agenda-card');
        const emptyMsg = document.getElementById('agenda-empty-filter');

        if (filterBtns.length && cards.length) {
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const target = this.getAttribute('data-agenda-filter');
                    let visible = 0;

                    filterBtns.forEach(b => {
                        const active = b === this;
                        b.setAttribute('aria-pressed', String(active));
                        b.classList.toggle('bg-ink', active);
                        b.classList.toggle('text-white', active);
                        b.classList.toggle('text-[#404045]', !active);
                    });

                    cards.forEach(card => {
                        const types = (card.getAttribute('data-agenda-types') || '').split(' ');
                        const show = target === 'all' || types.includes(target);
                        card.hidden = !show;
                        if (show) visible++;
                    });

                    if (emptyMsg) {
                        emptyMsg.hidden = visible > 0;
                    }
                });
            });
        }

        // 2. Notificaciones OneSignal
        const btnOneSignal = document.getElementById('btn-onesignal');
        if (btnOneSignal) {
            btnOneSignal.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.OneSignal) {
                    window.OneSignal.push(function() {
                        OneSignal.showSlidedownPrompt();
                    });
                }
            });
        }

        // 3. Swiper exterior (espacios) + Swipers interiores (fotos de cada sala con nested: true)
        if (typeof Swiper === 'undefined') return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const pad2 = (n) => String(n).padStart(2, '0');

        const outerEl = document.querySelector('.cc-espacios-outer-swiper');
        const spaceCounter = document.getElementById('cc-space-counter');
        const totalSpaces = <?php echo (int) $total_espacios; ?>;

        if (outerEl) {
            new Swiper(outerEl, {
                slidesPerView: 1,
                spaceBetween: 0,
                speed: prefersReducedMotion ? 0 : 450,
                grabCursor: true,
                navigation: {
                    prevEl: '#cc-space-prev',
                    nextEl: '#cc-space-next',
                },
                pagination: {
                    el: '.cc-outer-pagination',
                    clickable: true,
                },
                on: {
                    slideChange: function() {
                        if (spaceCounter) {
                            spaceCounter.textContent = pad2(this.activeIndex + 1) + ' / ' + pad2(totalSpaces);
                        }
                    },
                },
            });
        }

        document.querySelectorAll('.cc-inner-wrap').forEach((wrap) => {
            const innerEl = wrap.querySelector('.cc-fotos-inner-swiper');
            const prevBtn = wrap.querySelector('.cc-inner-prev');
            const nextBtn = wrap.querySelector('.cc-inner-next');
            const counter = wrap.querySelector('.cc-inner-counter');
            const slides = innerEl ? innerEl.querySelectorAll('.swiper-slide') : [];

            if (!innerEl || slides.length <= 1) return;

            new Swiper(innerEl, {
                nested: true,
                loop: true,
                grabCursor: true,
                speed: prefersReducedMotion ? 0 : 400,
                navigation: {
                    prevEl: prevBtn,
                    nextEl: nextBtn,
                },
                on: {
                    slideChange: function() {
                        if (counter) {
                            counter.textContent = 'Foto ' + (this.realIndex + 1) + ' de ' + slides.length;
                        }
                    },
                },
            });
        });
    });
</script>