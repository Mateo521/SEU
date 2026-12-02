<?php

/**
 * Componente: Agendas + Reserva de espacios (Estilo Editorial)
 */

$hoy = date('Ymd');

if (!function_exists('get_agenda_args')) {
    function get_agenda_args($tipo_slug, $hoy)
    {
        return array(
            'post_type'      => 'evento_agenda',
            'posts_per_page' => 5,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'tipo_agenda',
                    'field'    => 'slug',
                    'terms'    => $tipo_slug,
                ),
            ),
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
        );
    }
}

$query_cultural      = new WP_Query(get_agenda_args('cultural', $hoy));
$query_institucional = new WP_Query(get_agenda_args('institucional', $hoy));
?>

<section id="agendas" class="border-t border-neutral-200 bg-paper py-6 text-ink">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- ENCABEZADO -->
        <div class="mb-10 flex flex-col justify-between gap-4 border-b border-neutral-300 pb-6 sm:flex-row sm:items-end">
            <div>
                <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Agendas
                </h2>
            </div>

            <button id="btn-onesignal" type="button" class="group inline-flex w-fit items-center gap-2 border border-neutral-900 bg-white px-4 py-2.5 text-xs font-medium uppercase tracking-wider text-ink transition hover:border-seu hover:bg-seu hover:text-white">
                <span class="material-symbols-outlined text-[18px] [font-variation-settings:'wght'_300]">notifications_active</span>
                <span>Activar notificaciones</span>
            </button>
        </div>

        <!-- CONTENEDOR BENTO: AGENDAS (8 cols) + RESERVA DE ESPACIOS (4 cols) -->
        <div class="grid grid-cols-1 gap-px border border-neutral-200 bg-neutral-200 lg:grid-cols-12">

            <!-- IZQUIERDA (8 cols): PESTAÑAS Y LISTADO -->
            <div class="flex flex-col bg-white lg:col-span-8">

                <!-- Barra de pestañas -->
                <div class="grid grid-cols-2 border-b border-neutral-200" role="tablist">
                    <button id="tab-cultural" type="button" role="tab" aria-selected="true" class="tab-btn active border-b-2 border-seu bg-white px-6 py-4 text-left text-xs font-medium uppercase  text-ink transition sm:text-sm">
                        Agenda Cultural
                    </button>
                    <button id="tab-institucional" type="button" role="tab" aria-selected="false" class="tab-btn border-b-2 border-transparent border-l border-l-neutral-200 bg-neutral-50 px-6 py-4 text-left text-xs font-medium uppercase  text-neutral-500 transition hover:text-ink sm:text-sm">
                        Agenda Institucional
                    </button>
                </div>

                <!-- Panel Cultural -->
                <div id="panel-cultural" class="flex-1 divide-y divide-neutral-200">
                    <?php if ($query_cultural->have_posts()) : while ($query_cultural->have_posts()) : $query_cultural->the_post();
                            $fecha_raw = get_field('fecha_evento');
                            $hora      = get_field('hora_evento');
                            $lugar     = get_field('lugar_evento');
                            $dia       = '';
                            $mes       = '';
                            if ($fecha_raw) {
                                $timestamp = strtotime($fecha_raw);
                                $dia       = date_i18n('j', $timestamp);
                                $mes       = date_i18n('M', $timestamp);
                            }
                    ?>
                            <article class="group relative flex flex-col items-start gap-5 p-6 transition-colors hover:bg-neutral-50 sm:flex-row sm:items-center">
                                <time class="flex h-20 w-16 shrink-0 flex-col items-center justify-center border border-neutral-200 bg-paper text-center">
                                    <span class="font-sans text-2xl font-light tabular-nums text-seu"><?php echo esc_html($dia ?: '—'); ?></span>
                                    <span class="text-[11px] font-medium uppercase tracking-wider text-neutral-500"><?php echo esc_html($mes); ?></span>
                                </time>

                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="h-20 w-24 shrink-0 overflow-hidden border border-neutral-200 bg-neutral-100">
                                        <?php the_post_thumbnail('medium', array('class' => 'h-full w-full object-cover')); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="min-w-0 flex-1">
                                    <h3 class="text-base font-medium leading-snug text-ink transition-colors group-hover:text-seu">
                                        <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    <?php if ($lugar || $hora) : ?>
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-neutral-500">
                                            <span class="material-symbols-outlined text-[15px] text-neutral-400 [font-variation-settings:'wght'_300]">location_on</span>
                                            <span class="truncate"><?php echo esc_html($lugar); ?><?php echo ($lugar && $hora) ? ' · ' : ''; ?><?php echo esc_html($hora); ?></span>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (get_the_content()) : ?>
                                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-neutral-500">
                                            <?php echo esc_html(wp_strip_all_tags(get_the_content())); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <span class="material-symbols-outlined hidden shrink-0 text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu sm:block">north_east</span>
                            </article>
                        <?php endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <div class="p-10 text-sm text-neutral-500">
                            No hay eventos culturales programados próximamente.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Panel Institucional -->
                <div id="panel-institucional" class="hidden flex-1 divide-y divide-neutral-200">
                    <?php if ($query_institucional->have_posts()) : while ($query_institucional->have_posts()) : $query_institucional->the_post();
                            $fecha_raw = get_field('fecha_evento');
                            $hora      = get_field('hora_evento');
                            $lugar     = get_field('lugar_evento');
                            $dia       = '';
                            $mes       = '';
                            if ($fecha_raw) {
                                $timestamp = strtotime($fecha_raw);
                                $dia       = date_i18n('j', $timestamp);
                                $mes       = date_i18n('M', $timestamp);
                            }
                    ?>
                            <article class="group relative flex flex-col items-start gap-5 p-6 transition-colors hover:bg-neutral-50 sm:flex-row sm:items-center">
                                <time class="flex h-20 w-16 shrink-0 flex-col items-center justify-center border border-neutral-200 bg-paper text-center">
                                    <span class="font-sans text-2xl font-light tabular-nums text-seu"><?php echo esc_html($dia ?: '—'); ?></span>
                                    <span class="text-[11px] font-medium uppercase tracking-wider text-neutral-500"><?php echo esc_html($mes); ?></span>
                                </time>

                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="h-20 w-24 shrink-0 overflow-hidden border border-neutral-200 bg-neutral-100">
                                        <?php the_post_thumbnail('medium', array('class' => 'h-full w-full object-cover')); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="min-w-0 flex-1">
                                    <h3 class="text-base font-medium leading-snug text-ink transition-colors group-hover:text-seu">
                                        <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    <?php if ($lugar || $hora) : ?>
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-neutral-500">
                                            <span class="material-symbols-outlined text-[15px] text-neutral-400 [font-variation-settings:'wght'_300]">location_on</span>
                                            <span class="truncate"><?php echo esc_html($lugar); ?><?php echo ($lugar && $hora) ? ' · ' : ''; ?><?php echo esc_html($hora); ?></span>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (get_the_content()) : ?>
                                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-neutral-500">
                                            <?php echo esc_html(wp_strip_all_tags(get_the_content())); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <span class="material-symbols-outlined hidden shrink-0 text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu sm:block">north_east</span>
                            </article>
                        <?php endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <div class="p-10 text-sm text-neutral-500">
                            No hay eventos institucionales programados próximamente.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- DERECHA (4 cols): RESERVA DE ESPACIOS (CENTRO CULTURAL) -->
            <aside id="reservas" class="flex flex-col justify-between bg-seu p-8 text-white sm:p-10 lg:col-span-4">
                <div>
                    <div class="mb-6 flex items-center justify-between border-b border-white/15 pb-5">
                        <div>
                            <span class="block text-[10px] font-medium uppercase tracking-[0.2em] text-neutral-400">
                                Centro Cultural UNSL
                            </span>
                            <h3 class="mt-1 font-sans text-2xl font-light tracking-tight text-white">
                                Reserva de espacios
                            </h3>
                        </div>
                        <span class="material-symbols-outlined text-[24px] text-white/40 [font-variation-settings:'wght'_200]">calendar_month</span>
                    </div>

                    <p class="text-sm leading-relaxed text-neutral-300">
                        Consultá la disponibilidad del Auditorio Mauricio López y el Microcine, y gestioná tu solicitud de reserva en línea.
                    </p>

                    <ul class="mt-6 divide-y divide-white/10 border-y border-white/10 text-xs text-neutral-300">
                        <li class="flex items-center justify-between py-3">
                            <span>Auditorio Mauricio López</span>
                            <span class="text-neutral-400">430 butacas</span>
                        </li>
                        <li class="flex items-center justify-between py-3">
                            <span>Microcine</span>
                            <span class="text-neutral-400">75 personas</span>
                        </li>
                        <li class="flex items-center justify-between py-3">
                            <span>Sala de Exposiciones</span>
                            <span class="text-neutral-400">14 × 21 m</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-8">
                    <a href="<?php echo esc_url(home_url('/centro-cultural')); ?>" class="group flex w-full items-center justify-between bg-white px-5 py-3.5 text-sm font-medium text-neutral-950 transition hover:bg-seu hover:text-white">
                        <span>Ver calendario y reservar</span>
                        <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                    </a>
                </div>
            </aside>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabCultural = document.getElementById('tab-cultural');
        const tabInstitucional = document.getElementById('tab-institucional');
        const panelCultural = document.getElementById('panel-cultural');
        const panelInstitucional = document.getElementById('panel-institucional');

        if (tabCultural && tabInstitucional) {
            function mostrarAgenda(tipo) {
                const esCultural = tipo === 'cultural';

                panelCultural.classList.toggle('hidden', !esCultural);
                panelInstitucional.classList.toggle('hidden', esCultural);
                tabCultural.setAttribute('aria-selected', String(esCultural));
                tabInstitucional.setAttribute('aria-selected', String(!esCultural));

                tabCultural.classList.toggle('border-seu', esCultural);
                tabCultural.classList.toggle('border-transparent', !esCultural);
                tabCultural.classList.toggle('bg-white', esCultural);
                tabCultural.classList.toggle('bg-neutral-50', !esCultural);
                tabCultural.classList.toggle('text-ink', esCultural);
                tabCultural.classList.toggle('text-neutral-500', !esCultural);

                tabInstitucional.classList.toggle('border-seu', !esCultural);
                tabInstitucional.classList.toggle('border-transparent', esCultural);
                tabInstitucional.classList.toggle('bg-white', !esCultural);
                tabInstitucional.classList.toggle('bg-neutral-50', esCultural);
                tabInstitucional.classList.toggle('text-ink', !esCultural);
                tabInstitucional.classList.toggle('text-neutral-500', esCultural);
            }

            tabCultural.addEventListener('click', () => mostrarAgenda('cultural'));
            tabInstitucional.addEventListener('click', () => mostrarAgenda('institucional'));
        }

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
    });
</script>