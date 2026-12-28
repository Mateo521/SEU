<?php
/**
 * Componente: Noticias SEU — Layout Editorial de Revista Universitaria
 * Nota principal horizontal a ancho completo + 3 notas verticales alineadas (sin espacios muertos).
 */

$noticias_query = new WP_Query(array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 4,
    'ignore_sticky_posts' => true,
));
?>

<section id="noticias" aria-labelledby="noticias-heading" class="bg-white py-16 text-ink sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

      
        <div class="mb-10 flex flex-col justify-between gap-4 border-b-2 border-ink pb-5 sm:flex-row sm:items-end">
            <div>
                
                <h2 id="noticias-heading" class="mt-2 font-sans text-3xl font-bold tracking-[-0.02em] text-ink sm:text-4xl">
                    Noticias SEU
                </h2>
            </div>

            <a
                href="<?php echo esc_url(home_url('/noticias')); ?>"
                class="group inline-flex w-fit items-center gap-2 text-sm font-bold text-ink transition-colors hover:text-seu">
                <span class="border-b border-ink pb-0.5 transition-colors group-hover:border-seu">Ver archivo de noticias</span>
                <span class="material-symbols-outlined text-[17px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <?php if ($noticias_query->have_posts()) :
            $noticias_query->the_post();
            $categorias = get_the_category();
            $cat_label  = !empty($categorias) ? $categorias[0]->name : 'Institucional';
            $extracto   = get_the_excerpt();
            if (empty($extracto)) {
                $extracto = wp_trim_words(wp_strip_all_tags(get_the_content()), 30, '…');
            }
        ?>

            
            <article class="group relative grid grid-cols-1 items-center gap-6 pb-10 lg:grid-cols-12 lg:gap-10">
                <div class="overflow-hidden rounded-sm bg-neutral-100 lg:col-span-7">
                    <div class="aspect-[16/9] w-full overflow-hidden">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', array(
                                'class' => 'h-full w-full object-cover transition-transform duration-700 ',
                                'alt'   => esc_attr(get_the_title()),
                            )); ?>
                        <?php else : ?>
                            <div class="flex h-full w-full items-center justify-center bg-paper text-neutral-400" aria-hidden="true">
                                <span class="material-symbols-outlined text-[48px]">newspaper</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex flex-col justify-center lg:col-span-5">
                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        <span class="bg-seu px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white">
                            <?php echo esc_html($cat_label); ?>
                        </span>
                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="font-bold text-[#52525b]">
                            <?php echo esc_html(get_the_date('j \d\e F, Y')); ?>
                        </time>
                    </div>

                    <h3 class="mt-4 font-sans text-2xl font-bold leading-[1.18] tracking-[-0.015em] text-ink transition-colors group-hover:text-seu sm:text-3xl lg:text-[2rem]">
                        <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                            <?php echo esc_html(get_the_title()); ?>
                        </a>
                    </h3>

                    <?php if (!empty($extracto)) : ?>
                        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-[#404045] sm:text-base">
                            <?php echo esc_html($extracto); ?>
                        </p>
                    <?php endif; ?>

                    <div class="mt-6">
                        <span class="inline-flex items-center gap-2 text-sm font-bold text-seu">
                            <span>Leer nota completa</span>
                            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </article>

            <!-- Nivel 2: 3 notas secundarias en columnas horizontales equilibradas -->
            <?php if ($noticias_query->post_count > 1) : ?>
                <div class="grid grid-cols-1 gap-8 border-t border-neutral-200 pt-10 md:grid-cols-3">
                    <?php while ($noticias_query->have_posts()) : $noticias_query->the_post();
                        $categorias = get_the_category();
                        $cat_label  = !empty($categorias) ? $categorias[0]->name : 'Noticias';
                        $resumen    = get_the_excerpt();
                        if (empty($resumen)) {
                            $resumen = wp_trim_words(wp_strip_all_tags(get_the_content()), 16, '…');
                        }
                    ?>
                        <article class="group relative flex flex-col">
                            <div class="aspect-[16/10] w-full overflow-hidden rounded-sm bg-paper">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', array(
                                        'class' => 'h-full w-full object-cover transition-transform duration-500 ',
                                        'alt'   => esc_attr(get_the_title()),
                                    )); ?>
                                <?php else : ?>
                                    <div class="flex h-full w-full items-center justify-center border border-neutral-200 text-neutral-400" aria-hidden="true">
                                        <span class="material-symbols-outlined text-[32px]">article</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                                <span class="text-seu"><?php echo esc_html($cat_label); ?></span>
                                <span class="text-neutral-300" aria-hidden="true">·</span>
                                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="text-[#57575e]">
                                    <?php echo esc_html(get_the_date('j M Y')); ?>
                                </time>
                            </div>

                            <h3 class="mt-2 font-sans text-lg font-bold leading-snug text-ink transition-colors group-hover:text-seu">
                                <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                    <?php echo esc_html(get_the_title()); ?>
                                </a>
                            </h3>

                            <?php if (!empty($resumen)) : ?>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#52525b]">
                                    <?php echo esc_html($resumen); ?>
                                </p>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <div class="rounded-sm border border-neutral-200 bg-paper p-8 text-sm text-[#52525b]">
                Todavía no hay noticias publicadas para mostrar.
            </div>
        <?php endif;
        wp_reset_postdata(); ?>

    </div>
</section>
