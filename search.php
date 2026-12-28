<?php
/**
 * Plantilla de resultados de búsqueda — SEU UNSL
 * Búsqueda completa con filtros por tipo de contenido, resaltado seguro de términos,
 * metadatos contextuales ACF, paginación accesible y sugerencias ante resultados vacíos.
 */
get_header();

global $wp_query;

$termino         = trim(get_search_query(false));
$tipo_activo     = isset($_GET['tipo']) ? sanitize_key(wp_unslash($_GET['tipo'])) : 'all';
$total_encontrados = ($termino !== '') ? (int) $wp_query->found_posts : 0;

$tipos_config = array(
    'all'           => array('label' => 'Todos',          'singular' => 'Resultado',    'icon' => 'apps'),
    'post'          => array('label' => 'Noticias',       'singular' => 'Noticia',      'icon' => 'newspaper'),
    'capacitacion'  => array('label' => 'Capacitaciones', 'singular' => 'Capacitación', 'icon' => 'school'),
    'diplomatura'   => array('label' => 'Diplomaturas',   'singular' => 'Diplomatura',  'icon' => 'menu_book'),
    'proyecto'      => array('label' => 'Proyectos',      'singular' => 'Proyecto',     'icon' => 'hub'),
    'evento_agenda' => array('label' => 'Agendas',        'singular' => 'Agenda',       'icon' => 'calendar_month'),
    'page'          => array('label' => 'Páginas',        'singular' => 'Institucional','icon' => 'description'),
);

if (!isset($tipos_config[$tipo_activo])) {
    $tipo_activo = 'all';
}

// Calcular conteos reales por tipo cuando hay término de búsqueda
$conteos = array('all' => 0);
if ($termino !== '') {
    foreach ($tipos_config as $slug => $cfg) {
        if ($slug === 'all') {
            continue;
        }
        $q_count = new WP_Query(array(
            's'                      => $termino,
            'post_type'              => $slug,
            'post_status'            => 'publish',
            'posts_per_page'         => 1,
            'fields'                 => 'ids',
            'no_found_rows'          => false,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ));
        $conteos[$slug] = (int) $q_count->found_posts;
        $conteos['all'] += $conteos[$slug];
    }
}

// Resaltado seguro del término buscado sobre texto escapado
$resaltar_termino = function ($texto) use ($termino) {
    $seguro = esc_html($texto);
    if ($termino === '' || mb_strlen($termino) < 2) {
        return $seguro;
    }
    $palabras = preg_split('/\s+/', $termino, -1, PREG_SPLIT_NO_EMPTY);
    if (empty($palabras)) {
        return $seguro;
    }
    $patrones = array_map(function ($p) {
        return preg_quote(esc_html($p), '/');
    }, array_slice($palabras, 0, 5));
    $regex = '/(' . implode('|', $patrones) . ')/iu';
    return preg_replace($regex, '<mark class="rounded-sm bg-seu-soft px-1 font-bold text-seu">$1</mark>', $seguro);
};

$sugerencias = array('Capacitaciones', 'Diplomaturas', 'Auditorio', 'Becas', 'PEIS', 'Convocatorias');

$secciones_portal = array(
    array('label' => 'Noticias SEU',        'url' => home_url('/noticias')),
    array('label' => 'Capacitaciones',      'url' => home_url('/capacitaciones')),
    array('label' => 'Diplomaturas',        'url' => home_url('/diplomaturas')),
    array('label' => 'Proyectos',           'url' => home_url('/proyectos')),
    array('label' => 'Agendas',             'url' => home_url('/agenda-eventos')),
    array('label' => 'Centro Cultural',     'url' => home_url('/centro-cultural')),
    array('label' => 'Becas y Pasantías',   'url' => home_url('/becas-y-pasantias')),
    array('label' => 'Contacto',            'url' => home_url('/contacto')),
);
?>

<main id="contenido" class="bg-white text-ink">

    <!-- Cabecera institucional oscura con buscador destacado -->
    <header class="dark-surface border-b-4 border-seu bg-ink text-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

            <div class="mb-6">
                <a
                    href="<?php echo esc_url(home_url('/')); ?>"
                    class="group inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-neutral-300 transition-colors hover:text-white">
                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:-translate-x-0.5" aria-hidden="true">arrow_back</span>
                    <span>Volver al inicio</span>
                </a>
            </div>

            <div class="max-w-3xl">
                <p class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-[0.16em] text-neutral-300">

                    <span>Buscador</span>
                </p>

                <?php if ($termino !== '') : ?>
                    <h1 class="mt-3 font-sans text-3xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.75rem]">
                        Resultados para «<?php echo esc_html($termino); ?>»
                    </h1>
                    <p class="mt-3 text-sm font-bold text-neutral-300 sm:text-base" role="status">
                        <?php
                        if ($total_encontrados === 1) {
                            echo 'Se encontró 1 resultado';
                        } else {
                            echo esc_html(sprintf('Se encontraron %d resultados', $total_encontrados));
                        }
                        if ($tipo_activo !== 'all') {
                            echo ' en ' . esc_html($tipos_config[$tipo_activo]['label']);
                        }
                        ?>.
                    </p>
                <?php else : ?>
                    <h1 class="mt-3 font-sans text-3xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.75rem]">
                        Buscador institucional
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-300 sm:text-base">
                        Encontrá capacitaciones, diplomaturas, proyectos de extensión, noticias, agenda de eventos e información institucional.
                    </p>
                <?php endif; ?>

                <!-- Formulario principal de búsqueda -->
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="mt-7">
                    <label for="pagina-busqueda-input" class="sr-only">Término de búsqueda</label>
                    <div class="flex flex-col gap-2 sm:flex-row sm:gap-0 sm:overflow-hidden sm:rounded-sm">
                        <div class="flex flex-1 items-center rounded-sm bg-white px-3.5 focus-within:ring-2 focus-within:ring-inset focus-within:ring-seu sm:rounded-none">
                            <span class="material-symbols-outlined shrink-0 text-[22px] text-[#52525b]" aria-hidden="true">search</span>
                            <input
                                id="pagina-busqueda-input"
                                type="search"
                                name="s"
                                value="<?php echo esc_attr($termino); ?>"
                                placeholder="Escribí una palabra clave (ej: diplomatura, auditorio, PEIS)..."
                                autocomplete="off"
                                class="w-full min-w-0 bg-transparent px-3 py-3.5 text-base text-ink outline-none placeholder:text-[#57575e]">
                        </div>
                        <button
                            type="submit"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-sm bg-seu px-7 py-3.5 text-sm font-bold uppercase tracking-wider text-white transition-colors hover:bg-seu-light sm:rounded-none">
                            <span>Buscar</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </header>

    <!-- Barra de filtros por tipo de contenido -->
    <?php if ($termino !== '' && $conteos['all'] > 0) : ?>
        <nav aria-label="Filtrar resultados por tipo de contenido" class="border-b border-neutral-200 bg-paper">
            <div class="mx-auto max-w-7xl px-4 py-3.5 sm:px-6 lg:px-8">
                <ul class="flex flex-wrap items-center gap-2">
                    <?php foreach ($tipos_config as $slug => $cfg) :
                        $cantidad  = isset($conteos[$slug]) ? $conteos[$slug] : 0;
                        $es_activo = ($slug === $tipo_activo);
                        if ($slug !== 'all' && $cantidad === 0 && !$es_activo) {
                            continue;
                        }
                        $filter_url = ($slug === 'all')
                            ? add_query_arg(array('s' => $termino), home_url('/'))
                            : add_query_arg(array('s' => $termino, 'tipo' => $slug), home_url('/'));
                    ?>
                        <li>
                            <a
                                href="<?php echo esc_url($filter_url); ?>"
                                <?php echo $es_activo ? 'aria-current="page"' : ''; ?>
                                class="inline-flex items-center gap-2 rounded-sm border px-3.5 py-2 text-xs font-bold transition-colors <?php echo $es_activo ? 'border-seu bg-seu text-white' : 'border-neutral-300 bg-white text-ink hover:border-seu hover:text-seu'; ?>">
                                <span><?php echo esc_html($cfg['label']); ?></span>
                                <span class="tabular-nums <?php echo $es_activo ? 'text-white/90' : 'text-[#57575e]'; ?>">
                                    (<?php echo esc_html($cantidad); ?>)
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </nav>
    <?php endif; ?>

    <!-- Cuerpo de resultados + columna lateral -->
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">

            <!-- Resultados (8 cols) -->
            <div class="lg:col-span-8">

                <?php if ($termino !== '' && have_posts()) : ?>

                    <div class="divide-y divide-neutral-200 border-y border-neutral-200">
                        <?php while (have_posts()) : the_post();
                            $pid   = get_the_ID();
                            $ptype = get_post_type($pid);
                            $etiqueta_tipo = isset($tipos_config[$ptype]) ? $tipos_config[$ptype]['singular'] : 'Contenido';

                            // Metadatos específicos según CPT
                            $meta_secundaria = get_the_date('j \d\e F, Y', $pid);
                            $meta_extra      = '';

                            if (function_exists('get_field')) {
                                if ($ptype === 'evento_agenda') {
                                    $f_ev = get_field('fecha_evento', $pid);
                                    $h_ev = get_field('hora_evento', $pid);
                                    $l_ev = get_field('lugar_evento', $pid);
                                    if ($f_ev) {
                                        $meta_secundaria = date_i18n('j \d\e F, Y', strtotime($f_ev)) . ($h_ev ? ' · ' . $h_ev : '');
                                    }
                                    if ($l_ev) {
                                        $meta_extra = $l_ev;
                                    }
                                } elseif ($ptype === 'capacitacion') {
                                    $f_ini  = get_field('fecha_inicio', $pid);
                                    $aranc  = get_field('arancel', $pid);
                                    if ($f_ini) {
                                        $meta_secundaria = 'Inicio: ' . $f_ini;
                                    }
                                    if ($aranc) {
                                        $meta_extra = $aranc;
                                    }
                                }
                            }

                            $extracto = get_the_excerpt($pid);
                            if (empty($extracto)) {
                                $extracto = wp_trim_words(wp_strip_all_tags(get_the_content()), 28, '…');
                            }
                        ?>
                            <article class="group relative flex flex-col gap-5 py-7 transition-colors hover:bg-paper/60 sm:flex-row sm:items-start sm:px-3">

                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="h-44 w-full shrink-0 overflow-hidden rounded-sm border border-neutral-200 bg-paper sm:h-28 sm:w-40">
                                        <?php the_post_thumbnail('medium', array(
                                            'class'   => 'h-full w-full object-cover transition-transform duration-500 ',
                                            'alt'     => esc_attr(get_the_title()),
                                            'loading' => 'lazy',
                                        )); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                                        <span class="<?php echo $ptype === 'page' ? 'bg-ink text-white' : 'bg-seu text-white'; ?> px-2 py-0.5">
                                            <?php echo esc_html($etiqueta_tipo); ?>
                                        </span>
                                        <span class="text-[#52525b]"><?php echo esc_html($meta_secundaria); ?></span>
                                        <?php if ($meta_extra) : ?>
                                            <span class="text-neutral-300" aria-hidden="true">·</span>
                                            <span class="text-seu"><?php echo esc_html($meta_extra); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h2 class="mt-2 font-sans text-xl font-bold leading-snug text-ink transition-colors group-hover:text-seu">
                                        <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0">
                                            <?php echo $resaltar_termino(get_the_title()); ?>
                                        </a>
                                    </h2>

                                    <?php if (!empty($extracto)) : ?>
                                        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#404045]">
                                            <?php echo $resaltar_termino($extracto); ?>
                                        </p>
                                    <?php endif; ?>

                                    <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-seu">
                                        <span>Ver contenido</span>
                                        <span class="material-symbols-outlined text-[15px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                                    </span>
                                </div>

                            </article>
                        <?php endwhile; ?>
                    </div>

                    <!-- Paginación accesible -->
                    <?php
                    $pagination = paginate_links(array(
                        'total'     => $wp_query->max_num_pages,
                        'current'   => max(1, get_query_var('paged')),
                        'mid_size'  => 2,
                        'prev_text' => '← Anterior',
                        'next_text' => 'Siguiente →',
                        'type'      => 'array',
                        'add_args'  => array(
                            's'    => $termino,
                            'tipo' => $tipo_activo !== 'all' ? $tipo_activo : false,
                        ),
                    ));
                    if (!empty($pagination)) : ?>
                        <nav aria-label="Paginación de resultados" class="mt-10 flex flex-wrap items-center gap-2">
                            <?php foreach ($pagination as $page_link) :
                                $is_current = strpos($page_link, 'current') !== false;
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

                    <!-- Estado vacío o inicio de búsqueda -->
                    <div class="rounded-sm border border-neutral-200 border-t-4 border-t-seu bg-paper p-8 sm:p-10">
                        <span class="material-symbols-outlined text-[36px] text-seu" aria-hidden="true">
                            <?php echo $termino !== '' ? 'search_off' : 'manage_search'; ?>
                        </span>

                        <?php if ($termino !== '') : ?>
                            <h2 class="mt-4 font-sans text-2xl font-bold text-ink">
                                No encontramos resultados para «<?php echo esc_html($termino); ?>»
                            </h2>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#404045]">
                                Revisá la ortografía, probá con términos más breves o buscá usando alguna de las categorías sugeridas.
                            </p>

                            <?php if ($tipo_activo !== 'all') : ?>
                                <div class="mt-5">
                                    <a
                                        href="<?php echo esc_url(add_query_arg(array('s' => $termino), home_url('/'))); ?>"
                                        class="inline-flex items-center gap-2 rounded-sm bg-seu px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-seu-dark">
                                        <span>Buscar en todas las secciones</span>
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else : ?>
                            <h2 class="mt-4 font-sans text-2xl font-bold text-ink">
                                Ingresá una palabra clave para comenzar
                            </h2>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#404045]">
                                Podés buscar cursos, diplomaturas, convocatorias, noticias, proyectos de extensión o salas del Centro Cultural.
                            </p>
                        <?php endif; ?>

                        <div class="mt-7 border-t border-neutral-300 pt-6">
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#52525b]">
                                Búsquedas frecuentes
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <?php foreach ($sugerencias as $sug) : ?>
                                    <a
                                        href="<?php echo esc_url(add_query_arg(array('s' => $sug), home_url('/'))); ?>"
                                        class="rounded-sm border border-neutral-300 bg-white px-3.5 py-1.5 text-xs font-bold text-ink transition-colors hover:border-seu hover:bg-seu hover:text-white">
                                        <?php echo esc_html($sug); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

            <!-- Columna lateral (4 cols): Búsquedas rápidas + Secciones del portal -->
            <aside class="space-y-6 lg:sticky lg:top-28 lg:col-span-4">

                <div class="rounded-sm border border-neutral-200 bg-paper p-6">
                    <h2 class="border-b border-neutral-300 pb-3 font-sans text-base font-bold uppercase tracking-[0.1em] text-ink">
                        Búsquedas sugeridas
                    </h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <?php foreach ($sugerencias as $sug) : ?>
                            <a
                                href="<?php echo esc_url(add_query_arg(array('s' => $sug), home_url('/'))); ?>"
                                class="rounded-sm border border-neutral-300 bg-white px-3 py-1.5 text-xs font-bold text-ink transition-colors hover:border-seu hover:bg-seu-soft hover:text-seu">
                                <?php echo esc_html($sug); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="dark-surface rounded-sm  border-seu bg-ink p-6 text-white">
                    <h2 class="border-b border-white/15 pb-3 font-sans text-base font-bold uppercase tracking-[0.1em] text-white">
                        Explorar por sección
                    </h2>
                    <ul class="mt-2 divide-y divide-white/10 text-sm">
                        <?php foreach ($secciones_portal as $sec) : ?>
                            <li>
                                <a
                                    href="<?php echo esc_url($sec['url']); ?>"
                                    class="group flex items-center justify-between py-2.5 font-bold text-neutral-200 transition-colors hover:text-white">
                                    <span><?php echo esc_html($sec['label']); ?></span>
                                    <span class="material-symbols-outlined text-[16px] text-neutral-500 transition-transform group-hover:translate-x-0.5 group-hover:text-white" aria-hidden="true">
                                        arrow_forward
                                    </span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            </aside>

        </div>
    </div>

</main>

<?php get_footer(); ?>
