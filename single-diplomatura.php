<?php
/**
 * Plantilla individual: Diplomatura — SEU UNSL
 * Presentación académica limpia, descarga destacada de resolución PDF y navegación lateral.
 */
get_header();
?>

<main id="contenido" class="bg-white text-ink">
    <?php while (have_posts()) : the_post();
        $post_id          = get_the_ID();
        $terminos         = get_the_terms($post_id, 'categoria_formacion');
        $categoria_nombre = ($terminos && !is_wp_error($terminos)) ? $terminos[0]->name : '';

        $campo_pdf  = function_exists('get_field') ? get_field('resolucion_pdf', $post_id) : null;
        $url_pdf    = '';
        $nombre_pdf = 'Resolución oficial (PDF)';

        if (is_array($campo_pdf) && !empty($campo_pdf['url'])) {
            $url_pdf = $campo_pdf['url'];
            if (!empty($campo_pdf['filename'])) {
                $nombre_pdf = $campo_pdf['filename'];
            }
        } elseif (is_numeric($campo_pdf)) {
            $url_pdf = wp_get_attachment_url((int) $campo_pdf);
        } elseif (is_string($campo_pdf) && !empty($campo_pdf)) {
            $url_pdf = $campo_pdf;
        }

        $otras_diplomaturas = new WP_Query(array(
            'post_type'      => 'diplomatura',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => array($post_id),
        ));
    ?>

        <!-- Cabecera académica editorial -->
        <header class="border-b border-neutral-200 bg-paper">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

                <div class="mb-6">
                    <a
                        href="<?php echo esc_url(get_post_type_archive_link('diplomatura') ?: home_url('/diplomaturas')); ?>"
                        class="group inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-[#52525b] transition-colors hover:text-seu">
                        <span class="material-symbols-outlined text-[16px] transition-transform group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
                        <span>Volver a Diplomaturas</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">

                    <!-- Información principal (7 cols) -->
                    <div class="lg:col-span-7">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            <span class="inline-flex items-center gap-2 font-bold uppercase tracking-[0.16em] text-seu">
                                <span class="h-[2px] w-6 bg-seu" aria-hidden="true"></span>
                                <span>Diplomatura universitaria</span>
                            </span>
                            <?php if ($categoria_nombre) : ?>
                                <span class="bg-seu px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white">
                                    <?php echo esc_html($categoria_nombre); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1 class="mt-4 font-sans text-3xl font-bold leading-[1.12] tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.65rem]">
                            <?php the_title(); ?>
                        </h1>

                        <?php if (has_excerpt()) : ?>
                            <p class="mt-4 max-w-2xl text-base leading-relaxed text-[#404045]">
                                <?php echo esc_html(get_the_excerpt()); ?>
                            </p>
                        <?php endif; ?>

                        <div class="mt-7 flex flex-wrap items-center gap-3.5">
                            <?php if ($url_pdf) : ?>
                                <a
                                    href="<?php echo esc_url($url_pdf); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group inline-flex items-center gap-2 rounded-sm bg-seu px-6 py-3.5 text-sm font-bold text-white transition-colors hover:bg-seu-dark">
                                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">picture_as_pdf</span>
                                    <span>Descargar resolución (PDF)</span>
                                </a>
                            <?php endif; ?>

                            <a
                                href="<?php echo esc_url(home_url('/contacto')); ?>"
                                class="inline-flex items-center gap-2 rounded-sm border border-ink bg-white px-5 py-3.5 text-sm font-bold text-ink transition-colors hover:bg-ink hover:text-white">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                                <span>Consultar sobre esta diplomatura</span>
                            </a>
                        </div>
                    </div>

                    <!-- Imagen destacada enmarcada (5 cols) -->
                    <div class="lg:col-span-5">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="overflow-hidden rounded-sm border border-neutral-200 bg-white p-2 shadow-sm">
                                <?php the_post_thumbnail('large', array(
                                    'class'         => 'aspect-[16/10] w-full rounded-sm object-cover',
                                    'alt'           => esc_attr(get_the_title()),
                                    'fetchpriority' => 'high',
                                )); ?>
                            </div>
                        <?php else : ?>
                            <div class="dark-surface flex aspect-[16/10] flex-col items-center justify-center rounded-sm border-t-4 border-seu bg-ink p-8 text-center text-white">
                                <img
                                    src="<?php echo esc_url(get_template_directory_uri() . '/logo-seu-blanco.png'); ?>"
                                    alt="SEU UNSL"
                                    class="h-12 w-auto opacity-90">
                                <span class="mt-4 text-xs font-bold uppercase tracking-[0.16em] text-neutral-300">
                                    Secretaría de Extensión Universitaria
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </header>

        <!-- Cuerpo de la diplomatura + lateral documental -->
        <article class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-14">

                <!-- Contenido académico (8 cols) -->
                <div class="lg:col-span-8">
                    <div class="mb-6 border-b-2 border-ink pb-3">
                        <h2 class="font-sans text-2xl font-bold tracking-tight text-ink">
                            Descripción y plan de formación
                        </h2>
                    </div>

                    <div class=" text-base leading-[1.75] text-[#2a2a2e]
                        [&_p]:mb-5
                        [&_a]:font-bold [&_a]:text-seu [&_a]:underline [&_a]:underline-offset-4
                        [&_h2]:mt-9 [&_h2]:mb-3 [&_h2]:font-sans [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-ink
                        [&_h3]:mt-7 [&_h3]:mb-2 [&_h3]:font-sans [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-ink
                        [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6
                        [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6
                        [&_blockquote]:my-6 [&_blockquote]:border-l-4 [&_blockquote]:border-seu [&_blockquote]:bg-paper [&_blockquote]:px-5 [&_blockquote]:py-3.5 [&_blockquote]:italic
                        [&_table]:my-6 [&_table]:w-full [&_table]:border-collapse [&_table]:border [&_table]:border-neutral-200 [&_table]:text-left [&_table]:text-sm
                        [&_thead]:bg-paper [&_th]:border-b [&_th]:border-neutral-300 [&_th]:px-4 [&_th]:py-3 [&_th]:font-bold
                        [&_td]:border-b [&_td]:border-neutral-200 [&_td]:px-4 [&_td]:py-3">
                        <?php the_content(); ?>
                    </div>

                    <div class="mt-14 border-t-2 border-ink pt-6">
                        <a
                            href="<?php echo esc_url(get_post_type_archive_link('diplomatura') ?: home_url('/diplomaturas')); ?>"
                            class="group inline-flex items-center gap-2 text-sm font-bold text-ink transition-colors hover:text-seu">
                            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
                            <span>Ver todas las diplomaturas</span>
                        </a>
                    </div>
                </div>

                <!-- Columna lateral fija (4 cols): Documentación + Otras diplomaturas -->
                <aside class="space-y-8 lg:sticky lg:top-28 lg:col-span-4">

                    <div class="dark-surface overflow-hidden rounded-sm border-t-4 border-seu bg-ink p-6 text-white sm:p-7">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-neutral-400">
                            Documentación oficial
                        </p>

                        <dl class="mt-4 divide-y divide-white/10 text-sm">
                            <div class="py-3 first:pt-0">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Tipo de formación</dt>
                                <dd class="mt-1 font-bold text-white">Diplomatura de Extensión</dd>
                            </div>

                            <?php if ($categoria_nombre) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Área temática</dt>
                                    <dd class="mt-1 font-bold text-white"><?php echo esc_html($categoria_nombre); ?></dd>
                                </div>
                            <?php endif; ?>

                            <div class="py-3">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Institución avalante</dt>
                                <dd class="mt-1 text-neutral-200">Universidad Nacional de San Luis · SEU</dd>
                            </div>
                        </dl>

                        <div class="mt-5 space-y-2.5 border-t border-white/15 pt-5">
                            <?php if ($url_pdf) : ?>
                                <a
                                    href="<?php echo esc_url($url_pdf); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex w-full items-center justify-between gap-2 rounded-sm bg-seu px-4 py-3 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-seu-light">
                                    <span class="truncate"><?php echo esc_html($nombre_pdf); ?></span>
                                    <span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">download</span>
                                </a>
                            <?php endif; ?>

                            <button
                                type="button"
                                id="btn-copiar-dip"
                                class="flex w-full items-center justify-center gap-2 rounded-sm border border-white/25 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:border-white hover:bg-white/10">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span>
                                <span id="txt-copiar-dip">Copiar enlace</span>
                            </button>
                        </div>
                    </div>

                    <?php if ($otras_diplomaturas->have_posts()) : ?>
                        <div class="rounded-sm border border-neutral-200 bg-paper p-6">
                            <h3 class="border-b border-neutral-300 pb-3 font-sans text-base font-bold uppercase tracking-[0.1em] text-ink">
                                Otras diplomaturas
                            </h3>
                            <ul class="mt-2 divide-y divide-neutral-200">
                                <?php while ($otras_diplomaturas->have_posts()) : $otras_diplomaturas->the_post(); ?>
                                    <li class="py-3.5 first:pt-3 last:pb-0">
                                        <a href="<?php the_permalink(); ?>" class="group flex items-start justify-between gap-3">
                                            <span class="text-sm font-bold leading-snug text-ink transition-colors group-hover:text-seu">
                                                <?php echo esc_html(get_the_title()); ?>
                                            </span>
                                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[16px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:text-seu" aria-hidden="true">
                                                arrow_forward
                                            </span>
                                        </a>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    <?php endif;
                    wp_reset_postdata(); ?>

                </aside>

            </div>
        </article>

    <?php endwhile; ?>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btn-copiar-dip');
        const txt = document.getElementById('txt-copiar-dip');
        if (!btn || !txt) return;

        btn.addEventListener('click', async function() {
            try {
                await navigator.clipboard.writeText(window.location.href);
                txt.textContent = 'Enlace copiado';
                setTimeout(() => {
                    txt.textContent = 'Copiar enlace';
                }, 2500);
            } catch (e) {
                txt.textContent = 'Copiar desde barra';
            }
        });
    });
</script>

<?php get_footer(); ?>
