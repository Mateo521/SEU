<?php
/**
 * Plantilla individual: Capacitación — SEU UNSL
 * Cabecera institucional de alto impacto, ficha técnica ordenada y formulario de inscripción accesible.
 */
get_header();
?>

<main id="contenido" class="bg-white text-ink">
    <?php while (have_posts()) : the_post();
        $post_id           = get_the_ID();
        $sede              = function_exists('get_field') ? get_field('sede', $post_id) : '';
        $destinatarios     = function_exists('get_field') ? get_field('destinatarios', $post_id) : '';
        $fecha_inicio      = function_exists('get_field') ? get_field('fecha_inicio', $post_id) : '';
        $arancel           = function_exists('get_field') ? get_field('arancel', $post_id) : '';
        $duracion          = function_exists('get_field') ? get_field('duracion', $post_id) : '';
        $responsable       = function_exists('get_field') ? get_field('responsable', $post_id) : '';
        $correo_consultas  = function_exists('get_field') ? get_field('correo_consultas', $post_id) : '';
        $sin_inscripciones = function_exists('get_field') ? (bool) get_field('sin_inscripciones', $post_id) : false;

        $terminos = get_the_terms($post_id, 'categoria_formacion');
        $cat_formacion = ($terminos && !is_wp_error($terminos)) ? $terminos[0]->name : '';

        $datos_rapidos = array_filter(array(
            array('label' => 'Fecha de inicio', 'value' => $fecha_inicio, 'icon' => 'event'),
            array('label' => 'Duración',        'value' => $duracion,     'icon' => 'schedule'),
            array('label' => 'Arancel',         'value' => $arancel,      'icon' => 'payments'),
            array('label' => 'Sede / Modalidad','value' => $sede,         'icon' => 'location_on'),
        ), function ($item) {
            return !empty($item['value']);
        });
    ?>

        <!-- Cabecera oscura institucional de curso -->
        <header class="dark-surface border-b-4 border-seu bg-ink text-white">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

                <div class="mb-6">
                    <a
                        href="<?php echo esc_url(get_post_type_archive_link('capacitacion') ?: home_url('/capacitaciones')); ?>"
                        class="group inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-neutral-300 transition-colors hover:text-white">
                        <span class="material-symbols-outlined text-[16px] transition-transform group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
                        <span>Volver a Capacitaciones</span>
                    </a>
                </div>

                <div class="max-w-4xl">
                    <div class="flex flex-wrap items-center gap-2.5 text-xs">
                        <span class="bg-seu px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-white">
                            Capacitación
                        </span>
                        <?php if ($cat_formacion) : ?>
                            <span class="rounded-sm border border-white/25 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.12em] text-neutral-200">
                                <?php echo esc_html($cat_formacion); ?>
                            </span>
                        <?php endif; ?>

                        <?php if ($sin_inscripciones) : ?>
                            <span class="inline-flex items-center gap-1.5 rounded-sm bg-white/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-neutral-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-neutral-400" aria-hidden="true"></span>
                                <span>Inscripciones cerradas</span>
                            </span>
                        <?php else : ?>
                            <span class="inline-flex items-center gap-1.5 rounded-sm bg-emerald-950/80 border border-emerald-500/40 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-200">
                                <span>Inscripciones abiertas</span>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="mt-4 font-sans text-3xl font-bold leading-[1.12] tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.75rem]">
                        <?php the_title(); ?>
                    </h1>

                    <?php if (has_excerpt()) : ?>
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-neutral-300">
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>
                    <?php endif; ?>

                    <div class="mt-7 flex flex-wrap items-center gap-3.5">
                        <?php if ($sin_inscripciones) : ?>
                            <span class="inline-flex items-center gap-2 rounded-sm border border-white/20 bg-white/5 px-5 py-3 text-sm font-bold text-neutral-300">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">block</span>
                                <span>Cupos cerrados</span>
                            </span>
                        <?php else : ?>
                            <a
                                href="#inscripcion"
                                class="group inline-flex items-center gap-2 rounded-sm bg-seu px-6 py-3.5 text-sm font-bold text-white transition-colors hover:bg-seu-light">
                                <span>Inscribirse ahora</span>
                                <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-y-0.5" aria-hidden="true">arrow_downward</span>
                            </a>
                        <?php endif; ?>

                        <?php if ($correo_consultas) : ?>
                            <a
                                href="mailto:<?php echo esc_attr($correo_consultas); ?>"
                                class="inline-flex items-center gap-2 rounded-sm border border-white/30 px-5 py-3.5 text-sm font-bold text-white transition-colors hover:border-white hover:bg-white/10">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                                <span>Hacer consulta</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Banda de datos clave de la capacitación -->
                <?php if (!empty($datos_rapidos)) : ?>
                    <dl class="mt-10 grid grid-cols-1 gap-4 border-t border-white/15 pt-7 sm:grid-cols-2 lg:grid-cols-4">
                        <?php foreach ($datos_rapidos as $dato) : ?>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined mt-0.5 text-[20px] text-seu-light" aria-hidden="true"><?php echo esc_html($dato['icon']); ?></span>
                                <div>
                                    <dt class="text-[11px] font-bold uppercase tracking-[0.14em] text-neutral-400">
                                        <?php echo esc_html($dato['label']); ?>
                                    </dt>
                                    <dd class="mt-0.5 text-sm font-bold text-white">
                                        <?php echo esc_html($dato['value']); ?>
                                    </dd>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                <?php endif; ?>

            </div>
        </header>

        <!-- Cuerpo principal: Programa + Formulario (8 cols) y Ficha + Afiche (4 cols) -->
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-14">

                <!-- Columna izquierda (8 cols) -->
                <div class="lg:col-span-8">

                    <section aria-labelledby="programa-heading">
                        <div class="mb-6 border-b-2 border-ink pb-3">
                            <h2 id="programa-heading" class="font-sans text-2xl font-bold tracking-tight text-ink">
                                Sobre esta capacitación
                            </h2>
                        </div>

                        <div class=" text-base leading-[1.75] text-[#2a2a2e]
                            [&_p]:mb-5
                            [&_a]:font-bold [&_a]:text-seu [&_a]:underline [&_a]:underline-offset-4
                            [&_h2]:mt-9 [&_h2]:mb-3 [&_h2]:font-sans [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-ink
                            [&_h3]:mt-7 [&_h3]:mb-2 [&_h3]:font-sans [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-ink
                            [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6
                            [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6
                            [&_blockquote]:my-6 [&_blockquote]:border-l-4 [&_blockquote]:border-seu [&_blockquote]:bg-paper [&_blockquote]:px-5 [&_blockquote]:py-3.5 [&_blockquote]:italic">
                            <?php the_content(); ?>
                        </div>
                    </section>

                    <!-- Sección de Inscripción -->
                    <section id="inscripcion" aria-labelledby="inscripcion-heading" class="mt-14 scroll-mt-28 border-t-2 border-ink pt-10">
                        <?php if ($sin_inscripciones) : ?>
                            <div class="rounded-sm border border-neutral-200 border-l-4 border-l-ink bg-paper p-6 sm:p-8" role="status">
                                <div class="flex items-start gap-3.5">
                                    <span class="material-symbols-outlined mt-0.5 text-[24px] text-seu" aria-hidden="true">info</span>
                                    <div>
                                        <h2 id="inscripcion-heading" class="font-sans text-xl font-bold text-ink">
                                            Inscripciones cerradas
                                        </h2>
                                        <p class="mt-2 text-sm leading-relaxed text-[#404045]">
                                            En este momento no se encuentran habilitadas nuevas inscripciones para esta propuesta formativa.
                                        </p>
                                        <?php if ($correo_consultas) : ?>
                                            <p class="mt-3 text-sm text-[#404045]">
                                                Por consultas sobre futuras ediciones escribí a
                                                <a href="mailto:<?php echo esc_attr($correo_consultas); ?>" class="font-bold text-seu hover:underline">
                                                    <?php echo esc_html($correo_consultas); ?>
                                                </a>.
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php else : ?>
                            <h2 id="inscripcion-heading" class="sr-only">Formulario de inscripción</h2>
                            <?php get_template_part('template-parts/components/form-inscripcion'); ?>
                        <?php endif; ?>
                    </section>

                </div>

                <!-- Columna lateral fija (4 cols): Afiche + Ficha completa -->
                <aside class="space-y-6 lg:sticky lg:top-28 lg:col-span-4">

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="overflow-hidden rounded-sm border border-neutral-200 bg-paper p-2">
                            <?php the_post_thumbnail('large', array(
                                'class' => 'w-full h-auto rounded-sm object-contain',
                                'alt'   => esc_attr('Afiche de ' . get_the_title()),
                            )); ?>
                        </div>
                    <?php endif; ?>

                    <div class="rounded-sm border border-neutral-200 border-t-[3px] border-t-seu bg-paper p-6">
                        <h3 class="border-b border-neutral-300 pb-3 font-sans text-base font-bold uppercase tracking-[0.12em] text-ink">
                            Ficha técnica
                        </h3>

                        <dl class="mt-4 divide-y divide-neutral-200 text-sm">
                            <?php if ($responsable) : ?>
                                <div class="py-3 first:pt-0">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Responsable / Docente</dt>
                                    <dd class="mt-1 font-bold text-ink"><?php echo esc_html($responsable); ?></dd>
                                </div>
                            <?php endif; ?>

                            <?php if ($destinatarios) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Destinatarios</dt>
                                    <dd class="mt-1 text-[#2a2a2e]"><?php echo esc_html($destinatarios); ?></dd>
                                </div>
                            <?php endif; ?>

                            <?php if ($sede) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Sede / Lugar</dt>
                                    <dd class="mt-1 text-[#2a2a2e]"><?php echo esc_html($sede); ?></dd>
                                </div>
                            <?php endif; ?>

                            <?php if ($fecha_inicio) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Inicio</dt>
                                    <dd class="mt-1 font-bold text-ink"><?php echo esc_html($fecha_inicio); ?></dd>
                                </div>
                            <?php endif; ?>

                            <?php if ($duracion) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Duración</dt>
                                    <dd class="mt-1 text-[#2a2a2e]"><?php echo esc_html($duracion); ?></dd>
                                </div>
                            <?php endif; ?>

                            <?php if ($arancel) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Arancel</dt>
                                    <dd class="mt-1 font-bold text-seu"><?php echo esc_html($arancel); ?></dd>
                                </div>
                            <?php endif; ?>

                            <?php if ($correo_consultas) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Correo de consultas</dt>
                                    <dd class="mt-1 break-all">
                                        <a href="mailto:<?php echo esc_attr($correo_consultas); ?>" class="font-bold text-seu hover:underline">
                                            <?php echo esc_html($correo_consultas); ?>
                                        </a>
                                    </dd>
                                </div>
                            <?php endif; ?>
                        </dl>

                        <div class="mt-5 border-t border-neutral-300 pt-4">
                            <button
                                type="button"
                                id="btn-compartir-cap"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-sm border border-ink bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-ink transition-colors hover:bg-ink hover:text-white">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span>
                                <span id="txt-compartir-cap">Copiar enlace del curso</span>
                            </button>
                        </div>
                    </div>

                </aside>

            </div>
        </div>

    <?php endwhile; ?>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btn-compartir-cap');
        const txt = document.getElementById('txt-compartir-cap');
        if (!btn || !txt) return;

        btn.addEventListener('click', async function() {
            try {
                await navigator.clipboard.writeText(window.location.href);
                txt.textContent = 'Enlace copiado';
                setTimeout(() => {
                    txt.textContent = 'Copiar enlace del curso';
                }, 2500);
            } catch (e) {
                txt.textContent = 'Copiar desde barra';
            }
        });
    });
</script>

<?php get_footer(); ?>
