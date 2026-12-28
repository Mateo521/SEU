<?php

/**
 * Plantilla: Archivo de Noticias (home.php) — SEU UNSL
 * Cabecera editorial oscura con buscador de noticias, filtro por categoría,
 * nota destacada horizontal en página 1 y grilla limpia de 3 columnas.
 */
get_header();

$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

// Detectar taxonomía activa para categorías de noticias (personalizada o estándar)
$tax_activa = taxonomy_exists('categoria_noticia') ? 'categoria_noticia' : 'category';
$cat_activa = isset($_GET['cat_noticia']) ? sanitize_title(wp_unslash($_GET['cat_noticia'])) : '';

$terminos_disponibles = get_terms(array(
    'taxonomy'   => $tax_activa,
    'hide_empty' => true,
));
if (is_wp_error($terminos_disponibles)) {
    $terminos_disponibles = array();
}

$args_noticias = array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => ($paged === 1) ? 10 : 12,
    'paged'               => $paged,
    'ignore_sticky_posts' => true,
);

if ($cat_activa !== '') {
    $args_noticias['tax_query'] = array(
        array(
            'taxonomy' => $tax_activa,
            'field'    => 'slug',
            'terms'    => $cat_activa,
        ),
    );
}

$noticias_query = new WP_Query($args_noticias);
$noticias_url   = get_permalink(get_option('page_for_posts')) ?: home_url('/noticias');

$obtener_categoria = function ($post_id) use ($tax_activa) {
    $terms = get_the_terms($post_id, $tax_activa);
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }
    $cats = get_the_category($post_id);
    if (!empty($cats) && $cats[0]->slug !== 'sin-categoria') {
        return $cats[0]->name;
    }
    return 'Institucional';
};
?>

<main id="contenido" class="bg-white text-ink">


    <header class="dark-surface border-b-4 border-seu bg-ink text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid grid-cols-1 items-end gap-8 lg:grid-cols-12">

                <div class="lg:col-span-7">

                    <h1 class="mt-3 font-sans text-3xl font-bold leading-[1.08] tracking-[-0.02em] text-white sm:text-5xl">
                        Noticias
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-neutral-300 sm:text-lg">
                        Novedades institucionales, convocatorias, propuestas de formación y actividad cultural de la Secretaría de Extensión Universitaria.
                    </p>
                </div>


                <div class="lg:col-span-5">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="w-full">
                        <input type="hidden" name="tipo" value="post">
                        <label for="buscar-noticias" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.14em] text-neutral-300">
                            Buscar en noticias
                        </label>
                        <div class="flex overflow-hidden rounded-sm">
                            <input
                                id="buscar-noticias"
                                type="search"
                                name="s"
                                placeholder="Palabra clave..."
                                autocomplete="off"
                                class="min-w-0 flex-1 bg-white px-4 py-3 text-sm text-ink outline-none placeholder:text-[#57575e] focus:ring-2 focus:ring-inset focus:ring-seu">
                            <button
                                type="submit"
                                class="shrink-0 bg-seu px-5 py-3 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-seu-light">
                                Buscar
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </header>


    <?php if (!empty($terminos_disponibles)) : ?>
        <nav aria-label="Filtrar noticias por categoría" class="border-b border-neutral-200 bg-paper">
            <div class="mx-auto max-w-7xl px-4 py-3.5 sm:px-6 lg:px-8">
                <ul class="flex flex-wrap items-center gap-2">
                    <li>
                        <a
                            href="<?php echo esc_url($noticias_url); ?>"
                            <?php echo $cat_activa === '' ? 'aria-current="page"' : ''; ?>
                            class="inline-block rounded-sm border px-3.5 py-1.5 text-xs font-bold transition-colors <?php echo $cat_activa === '' ? 'border-seu bg-seu text-white' : 'border-neutral-300 bg-white text-ink hover:border-seu hover:text-seu'; ?>">
                            Todas
                        </a>
                    </li>
                    <?php foreach ($terminos_disponibles as $term) :
                        if ($term->slug === 'sin-categoria') {
                            continue;
                        }
                        $es_act = ($cat_activa === $term->slug);
                        $url_cat = add_query_arg('cat_noticia', $term->slug, $noticias_url);
                    ?>
                        <li>
                            <a
                                href="<?php echo esc_url($url_cat); ?>"
                                <?php echo $es_act ? 'aria-current="page"' : ''; ?>
                                class="inline-block rounded-sm border px-3.5 py-1.5 text-xs font-bold transition-colors <?php echo $es_act ? 'border-seu bg-seu text-white' : 'border-neutral-300 bg-white text-ink hover:border-seu hover:text-seu'; ?>">
                                <?php echo esc_html($term->name); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
    <?php endif; ?>


    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">

        <?php if ($noticias_query->have_posts()) : ?>

            <?php

            if ($paged === 1) :
                $noticias_query->the_post();
                $cat_lead = $obtener_categoria(get_the_ID());
                $extracto_lead = get_the_excerpt();
                if (empty($extracto_lead)) {
                    $extracto_lead = wp_trim_words(wp_strip_all_tags(get_the_content()), 30, '…');
                }
            ?>
                <article class="group relative grid grid-cols-1 items-center gap-6 border-b border-neutral-200 pb-12 lg:grid-cols-12 lg:gap-10">
                    <div class="overflow-hidden rounded-sm bg-paper lg:col-span-7">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array(
                                    'class'         => 'h-full w-full object-cover transition-transform duration-700 ',
                                    'alt'           => esc_attr(get_the_title()),
                                    'fetchpriority' => 'high',
                                )); ?>
                            <?php else : ?>
                                <div class="flex h-full w-full items-center justify-center border border-neutral-200 text-neutral-400" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[48px]">newspaper</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            <span class="bg-seu px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white">
                                <?php echo esc_html($cat_lead); ?>
                            </span>
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="font-bold text-[#52525b]">
                                <?php echo esc_html(get_the_date('j \d\e F, Y')); ?>
                            </time>
                        </div>

                        <h2 class="mt-4 font-sans text-2xl font-bold leading-[1.18] tracking-[-0.015em] text-ink transition-colors group-hover:text-seu sm:text-3xl lg:text-[2rem]">
                            <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                <?php echo esc_html(get_the_title()); ?>
                            </a>
                        </h2>

                        <?php if (!empty($extracto_lead)) : ?>
                            <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-[#404045] sm:text-base">
                                <?php echo esc_html($extracto_lead); ?>
                            </p>
                        <?php endif; ?>

                        <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-seu">
                            <span>Leer nota completa</span>
                            <span class="material-symbols-outlined text-[17px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </article>
            <?php else : ?>
                <div class="mb-8 flex items-center justify-between border-b border-neutral-200 pb-4 text-xs font-bold uppercase tracking-wider text-[#52525b]">
                    <span>Archivo de noticias</span>
                    <span class="tabular-nums">Página <?php echo esc_html($paged); ?> de <?php echo esc_html($noticias_query->max_num_pages); ?></span>
                </div>
            <?php endif; ?>


            <?php if ($noticias_query->have_posts()) : ?>
                <div class="<?php echo $paged === 1 ? 'mt-12' : ''; ?> grid grid-cols-1 gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                    <?php while ($noticias_query->have_posts()) : $noticias_query->the_post();
                        $cat_item = $obtener_categoria(get_the_ID());
                        $resumen  = get_the_excerpt();
                        if (empty($resumen)) {
                            $resumen = wp_trim_words(wp_strip_all_tags(get_the_content()), 18, '…');
                        }
                    ?>
                        <article class="group relative flex flex-col">
                            <div class="aspect-[16/10] w-full overflow-hidden rounded-sm bg-paper">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', array(
                                        'class'   => 'h-full w-full object-cover transition-transform duration-500 ',
                                        'alt'     => esc_attr(get_the_title()),
                                        'loading' => 'lazy',
                                    )); ?>
                                <?php else : ?>
                                    <div class="flex h-full w-full items-center justify-center border border-neutral-200 text-neutral-400" aria-hidden="true">
                                        <span class="material-symbols-outlined text-[32px]">article</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                                <span class="text-seu"><?php echo esc_html($cat_item); ?></span>
                                <span class="text-neutral-300" aria-hidden="true">·</span>
                                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="text-[#57575e]">
                                    <?php echo esc_html(get_the_date('j M Y')); ?>
                                </time>
                            </div>

                            <h2 class="mt-2 font-sans text-lg font-bold leading-snug text-ink transition-colors group-hover:text-seu">
                                <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                    <?php echo esc_html(get_the_title()); ?>
                                </a>
                            </h2>

                            <?php if (!empty($resumen)) : ?>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#52525b]">
                                    <?php echo esc_html($resumen); ?>
                                </p>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>


            <?php
            $pagination = paginate_links(array(
                'total'     => $noticias_query->max_num_pages,
                'current'   => $paged,
                'mid_size'  => 2,
                'prev_text' => '← Anterior',
                'next_text' => 'Siguiente →',
                'type'      => 'array',
                'add_args'  => $cat_activa !== '' ? array('cat_noticia' => $cat_activa) : false,
            ));

            if (!empty($pagination)) : ?>
                <nav aria-label="Paginación de noticias" class="mt-14 flex flex-wrap items-center justify-center gap-2 border-t border-neutral-200 pt-10">
                    <?php foreach ($pagination as $page_link) :
                        $is_current  = strpos($page_link, 'current') !== false;
                        $styled_link = str_replace(
                            'page-numbers',
                            'page-numbers inline-flex min-w-[2.5rem] items-center justify-center rounded-sm border px-3.5 py-2 text-sm font-bold transition-colors ' . ($is_current ? 'border-seu bg-seu text-white' : 'border-neutral-300 bg-white text-ink hover:border-seu hover:text-seu'),
                            $page_link
                        );
                        echo $styled_link;
                    endforeach; ?>
                </nav>
            <?php endif; ?>

        <?php else : ?>
            <div class="rounded-sm border border-neutral-200 border-t-4 border-t-seu bg-paper p-8 sm:p-10">
                <h2 class="font-sans text-2xl font-bold text-ink">No hay noticias para mostrar</h2>
                <p class="mt-2 text-sm text-[#52525b]">
                    <?php echo $cat_activa !== '' ? 'No se encontraron noticias en esta categoría.' : 'Todavía no hay noticias publicadas en este momento.'; ?>
                </p>
                <?php if ($cat_activa !== '') : ?>
                    <a href="<?php echo esc_url($noticias_url); ?>" class="mt-5 inline-flex items-center rounded-sm bg-seu px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-seu-dark">
                        Ver todas las noticias
                    </a>
                <?php endif; ?>
            </div>
        <?php endif;
        wp_reset_postdata(); ?>

    </div>
</main>

<?php get_footer(); ?>