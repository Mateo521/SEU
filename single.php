<?php

/**
 * Plantilla individual: Noticia institucional / Evento de agenda / Proyecto
 * Diseño editorial limpio, lectura óptima en PT Sans y alto contraste WCAG AAA.
 */
get_header();
?>

<main id="contenido" class="bg-white text-ink">
    <?php while (have_posts()) : the_post();
        $post_id   = get_the_ID();
        $post_type = get_post_type($post_id);


        $volver_url   = home_url('/noticias');
        $volver_label = 'Volver a Noticias';
        $tipo_label   = 'Noticia institucional';
        $cat_nombre   = '';

        $fecha_evento = '';
        $hora_evento  = '';
        $lugar_evento = '';

        if ($post_type === 'evento_agenda') {
            $volver_url   = home_url('/agenda-eventos');
            $volver_label = 'Volver a Agendas';
            $tipo_label   = 'Agenda SEU';
            $terms = get_the_terms($post_id, 'tipo_agenda');
            if ($terms && !is_wp_error($terms)) {
                $cat_nombre = $terms[0]->name;
            }
            if (function_exists('get_field')) {
                $fecha_raw    = get_field('fecha_evento', $post_id);
                $fecha_evento = $fecha_raw ? date_i18n('j \d\e F \d\e Y', strtotime($fecha_raw)) : '';
                $hora_evento  = get_field('hora_evento', $post_id);
                $lugar_evento = get_field('lugar_evento', $post_id);
            }
        } elseif ($post_type === 'proyecto') {
            $volver_url   = get_post_type_archive_link('proyecto') ?: home_url('/proyectos');
            $volver_label = 'Volver a Proyectos';
            $tipo_label   = 'Proyecto de Extensión';
            $terms = get_the_terms($post_id, 'tipo_proyecto');
            if ($terms && !is_wp_error($terms)) {
                $cat_nombre = $terms[0]->name;
            }
        } else {
            $terms_custom = get_the_terms($post_id, 'categoria_noticia');
            if ($terms_custom && !is_wp_error($terms_custom)) {
                $cat_nombre = $terms_custom[0]->name;
            } else {
                $cats = get_the_category($post_id);
                if (!empty($cats)) {
                    $cat_nombre = $cats[0]->name;
                }
            }
        }


        $word_count   = str_word_count(wp_strip_all_tags(get_the_content()));
        $reading_mins = max(1, (int) ceil($word_count / 200));

        $relacionadas = new WP_Query(array(
            'post_type'           => $post_type,
            'post_status'         => 'publish',
            'posts_per_page'      => 3,
            'post__not_in'        => array($post_id),
            'ignore_sticky_posts' => true,
        ));
    ?>


        <header class="border-b border-neutral-200 bg-paper">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

                <div class="mb-6">
                    <a
                        href="<?php echo esc_url($volver_url); ?>"
                        class="group inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-[#52525b] transition-colors hover:text-seu">
                        <span class="material-symbols-outlined text-[16px] transition-transform group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
                        <span><?php echo esc_html($volver_label); ?></span>
                    </a>
                </div>

                <div class="max-w-4xl">
                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-2 font-bold uppercase tracking-[0.16em] text-seu">
                            
                            <span><?php echo esc_html($tipo_label); ?></span>
                        </span>
                        <?php if ($cat_nombre) : ?>
                            <span class="bg-seu px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white">
                                <?php echo esc_html($cat_nombre); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="mt-4 font-sans text-3xl font-bold leading-[1.12] tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.85rem]">
                        <?php the_title(); ?>
                    </h1>

                    <?php if (has_excerpt()) : ?>
                        <p class="mt-5 max-w-3xl text-base leading-relaxed text-[#404045] sm:text-lg">
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>
                    <?php endif; ?>


                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-neutral-300/80 pt-5 text-xs font-bold text-[#52525b] sm:text-sm">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-seu" aria-hidden="true">calendar_today</span>
                            <span>Publicado el <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="text-ink"><?php echo esc_html(get_the_date('j \d\e F \d\e Y')); ?></time></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-seu" aria-hidden="true">schedule</span>
                            <span><?php echo esc_html($reading_mins); ?> min de lectura</span>
                        </span>
                    </div>
                </div>


                <?php if ($post_type === 'evento_agenda' && ($fecha_evento || $hora_evento || $lugar_evento)) : ?>
                    <dl class="mt-8 grid max-w-4xl grid-cols-1 gap-4 rounded-sm border border-neutral-200 border-l-4 border-l-seu bg-white p-5 sm:grid-cols-3">
                        <?php if ($fecha_evento) : ?>
                            <div>
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Fecha del evento</dt>
                                <dd class="mt-1 text-sm font-bold text-ink"><?php echo esc_html($fecha_evento); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if ($hora_evento) : ?>
                            <div>
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Horario</dt>
                                <dd class="mt-1 text-sm font-bold text-ink"><?php echo esc_html($hora_evento); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if ($lugar_evento) : ?>
                            <div>
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-[#57575e]">Lugar</dt>
                                <dd class="mt-1 text-sm font-bold text-ink"><?php echo esc_html($lugar_evento); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                <?php endif; ?>

            </div>
        </header>


        <article class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-14">


                <div class="lg:col-span-8">

                    <?php if (has_post_thumbnail()) :
                        $thumb_caption = wp_get_attachment_caption(get_post_thumbnail_id($post_id));
                    ?>
                        <figure class="mb-10 overflow-hidden rounded-sm border border-neutral-200 bg-paper">
                            <?php the_post_thumbnail('large', array(
                                'class'         => 'w-full h-auto max-h-[34rem] object-cover',
                                'alt'           => esc_attr(get_the_title()),
                                'fetchpriority' => 'high',
                            )); ?>
                            <?php if ($thumb_caption) : ?>
                                <figcaption class="border-t border-neutral-200 px-4 py-2.5 text-xs text-[#52525b]">
                                    <?php echo esc_html($thumb_caption); ?>
                                </figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endif; ?>


                    <div class=" text-base leading-[1.75] text-[#2a2a2e] sm:text-[1.0625rem]
                        [&_p]:mb-5
                        [&_a]:font-bold [&_a]:text-seu [&_a]:underline [&_a]:decoration-seu/40 [&_a]:underline-offset-4 [&_a:hover]:decoration-seu [&_a:hover]:text-seu-dark
                        [&_h2]:mt-10 [&_h2]:mb-4 [&_h2]:font-sans [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:tracking-tight [&_h2]:text-ink
                        [&_h3]:mt-8 [&_h3]:mb-3 [&_h3]:font-sans [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-ink
                        [&_h4]:mt-6 [&_h4]:mb-2 [&_h4]:font-sans [&_h4]:text-base [&_h4]:font-bold [&_h4]:uppercase [&_h4]:tracking-wider [&_h4]:text-ink
                        [&_ul]:my-5 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6
                        [&_ol]:my-5 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6
                        [&_li]:leading-relaxed
                        [&_blockquote]:my-7 [&_blockquote]:border-l-4 [&_blockquote]:border-seu [&_blockquote]:bg-paper [&_blockquote]:px-6 [&_blockquote]:py-4 [&_blockquote]:italic [&_blockquote]:text-ink
                        [&_img]:my-6 [&_img]:rounded-sm [&_img]:border [&_img]:border-neutral-200
                        [&_figure]:my-6
                        [&_table]:my-7 [&_table]:w-full [&_table]:border-collapse [&_table]:border [&_table]:border-neutral-200 [&_table]:text-left [&_table]:text-sm
                        [&_thead]:bg-paper [&_thead]:text-ink
                        [&_th]:border-b [&_th]:border-neutral-300 [&_th]:px-4 [&_th]:py-3 [&_th]:font-bold
                        [&_td]:border-b [&_td]:border-neutral-200 [&_td]:px-4 [&_td]:py-3">
                        <?php the_content(); ?>
                    </div>


                    <div class="mt-14 flex flex-wrap items-center justify-between gap-4 border-t-2 border-ink pt-6">
                        <a
                            href="<?php echo esc_url($volver_url); ?>"
                            class="group inline-flex items-center gap-2 text-sm font-bold text-ink transition-colors hover:text-seu">
                            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
                            <span><?php echo esc_html($volver_label); ?></span>
                        </a>

                        <a
                            href="#contenido"
                            class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#52525b] transition-colors hover:text-seu">
                            <span>Subir</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_upward</span>
                        </a>
                    </div>
                </div>


                <aside class="space-y-8 lg:sticky lg:top-28 lg:col-span-4">


                    <div class="dark-surface overflow-hidden rounded-sm border-t-4 border-seu bg-ink p-6 text-white sm:p-7">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-neutral-400">
                            Ficha editorial
                        </p>

                        <dl class="mt-4 divide-y divide-white/10 text-sm">
                            <div class="py-3 first:pt-0">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Publicación</dt>
                                <dd class="mt-1 font-bold tabular-nums text-white"><?php echo esc_html(get_the_date('d/m/Y')); ?></dd>
                            </div>

                            <?php if ($cat_nombre) : ?>
                                <div class="py-3">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Categoría</dt>
                                    <dd class="mt-1 font-bold text-white"><?php echo esc_html($cat_nombre); ?></dd>
                                </div>
                            <?php endif; ?>

                            <div class="py-3">
                                <dt class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Área</dt>
                                <dd class="mt-1 text-neutral-200">Secretaría de Extensión Universitaria · UNSL</dd>
                            </div>
                        </dl>

                        <div class="mt-5 grid grid-cols-2 gap-2.5 border-t border-white/15 pt-5">
                            <button
                                type="button"
                                id="btn-copiar-enlace"
                                class="inline-flex items-center justify-center gap-1.5 rounded-sm bg-seu px-3.5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-seu-light">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span>
                                <span id="texto-copiar-enlace">Copiar enlace</span>
                            </button>

                            <button
                                type="button"
                                onclick="window.print()"
                                class="inline-flex items-center justify-center gap-1.5 rounded-sm border border-white/25 px-3.5 py-2.5 text-xs font-bold text-white transition-colors hover:border-white hover:bg-white/10">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">print</span>
                                <span>Imprimir</span>
                            </button>
                        </div>
                    </div>


                    <?php if ($relacionadas->have_posts()) : ?>
                        <div class="rounded-sm border border-neutral-200 bg-paper p-6">
                            <h2 class="border-b border-neutral-300 pb-3 font-sans text-base font-bold uppercase tracking-[0.1em] text-ink">
                                También te puede interesar
                            </h2>
                            <ul class="mt-2 divide-y divide-neutral-200">
                                <?php while ($relacionadas->have_posts()) : $relacionadas->the_post(); ?>
                                    <li class="py-3.5 first:pt-3 last:pb-0">
                                        <a href="<?php the_permalink(); ?>" class="group block">
                                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="block text-[11px] font-bold uppercase tracking-wider text-seu">
                                                <?php echo esc_html(get_the_date('j M Y')); ?>
                                            </time>
                                            <span class="mt-1 block text-sm font-bold leading-snug text-ink transition-colors group-hover:text-seu">
                                                <?php echo esc_html(get_the_title()); ?>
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
        const btnCopiar = document.getElementById('btn-copiar-enlace');
        const textoCopiar = document.getElementById('texto-copiar-enlace');

        if (!btnCopiar || !textoCopiar) return;

        btnCopiar.addEventListener('click', async function() {
            try {
                await navigator.clipboard.writeText(window.location.href);
                textoCopiar.textContent = '¡Copiado!';
                setTimeout(() => {
                    textoCopiar.textContent = 'Copiar enlace';
                }, 2500);
            } catch (e) {
                textoCopiar.textContent = 'Copiar desde barra';
            }
        });
    });
</script>

<?php get_footer(); ?>