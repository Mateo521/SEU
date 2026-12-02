<?php

/**
 * Componente: Noticias destacadas (Estilo Editorial)
 */

$noticias_query = new WP_Query([
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 4,
    'ignore_sticky_posts' => true,
]);
?>
<section id="noticias" class="border-t border-neutral-200 bg-white py-6 text-ink">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-10 flex flex-col justify-between gap-4 border-b border-neutral-300 pb-6 sm:flex-row sm:items-end">
            <div>

                <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Noticias SEU
                </h2>
            </div>
            <a href="<?php echo esc_url(home_url('/noticias')); ?>" class="group inline-flex items-center gap-1.5 border-b border-neutral-900 pb-0.5 text-sm font-medium text-ink transition hover:border-seu hover:text-seu">
                <span>Ver todas</span>
                <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
            </a>
        </div>

        <?php if ($noticias_query->have_posts()) :
            $noticias_query->the_post();
            $categorias = get_the_category();
            $cat_label  = !empty($categorias) ? $categorias[0]->name : __('Noticias', 'seu');
        ?>
            <div class="grid grid-cols-1 gap-px border border-neutral-200 bg-neutral-200 lg:grid-cols-12">

                <!-- Noticia principal (7 cols) -->
                <article class="group relative isolate flex min-h-[26rem] flex-col justify-end overflow-hidden bg-neutral-950 lg:col-span-7">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['class' => 'absolute inset-0 h-full w-full object-cover transition-transform duration-700', 'alt' => '']); ?>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/10" aria-hidden="true"></div>

                    <div class="relative z-10 p-6 text-white sm:p-10">
                        <div class="mb-4 flex items-center gap-3 text-xs font-medium uppercase ">
                            <span class="bg-seu px-2.5 py-1 text-[10px] tracking-wider text-white">
                                <?php echo esc_html($cat_label); ?>
                            </span>
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="text-neutral-300">
                                <?php echo esc_html(get_the_date('d M Y')); ?>
                            </time>
                        </div>

                        <h3 class="max-w-xl font-sans text-2xl font-light leading-snug tracking-tight sm:text-3xl">
                            <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                <?php echo esc_html(get_the_title()); ?>
                            </a>
                        </h3>

                        <span class="mt-6 inline-flex items-center gap-1.5 border-b border-white/60 pb-0.5 text-sm font-medium text-white transition group-hover:border-white">
                            Leer noticia
                            <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                        </span>
                    </div>
                </article>

                <!-- 3 noticias secundarias (5 cols) -->
                <div class="flex flex-col divide-y divide-neutral-200 bg-white lg:col-span-5">
                    <?php while ($noticias_query->have_posts()) : $noticias_query->the_post();
                        $categorias = get_the_category();
                        $cat_label  = !empty($categorias) ? $categorias[0]->name : __('Noticias', 'seu');
                    ?>
                        <article class="group relative flex flex-1 items-center gap-5 p-6 transition-colors hover:bg-neutral-50">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="h-24 w-24 shrink-0 overflow-hidden border border-neutral-200 bg-neutral-100">
                                    <?php the_post_thumbnail('thumbnail', ['class' => 'h-full w-full object-cover transition-transform duration-500', 'alt' => '']); ?>
                                </div>
                            <?php else : ?>
                                <div class="flex h-24 w-24 shrink-0 items-center justify-center border border-neutral-200 bg-neutral-100 text-neutral-300" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[28px] [font-variation-settings:'wght'_200]">article</span>
                                </div>
                            <?php endif; ?>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[11px] font-medium uppercase tracking-wider">
                                    <span class="text-seu"><?php echo esc_html($cat_label); ?></span>
                                    <span class="text-neutral-300">/</span>
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="text-neutral-400">
                                        <?php echo esc_html(get_the_date('d/m/Y')); ?>
                                    </time>
                                </div>
                                <h3 class="mt-1.5 text-base font-medium leading-snug text-ink transition-colors group-hover:text-seu line-clamp-2">
                                    <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                        <?php echo esc_html(get_the_title()); ?>
                                    </a>
                                </h3>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

            </div>
        <?php else : ?>
            <div class="border border-neutral-200 bg-neutral-50 p-8 text-sm text-neutral-500">
                <?php esc_html_e('Todavía no hay noticias para mostrar.', 'seu'); ?>
            </div>
        <?php endif;
        wp_reset_postdata(); ?>

    </div>
</section>