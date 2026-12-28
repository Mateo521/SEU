<?php
/**
 * Template Name: Página centro cultural
 * Diseño arquitectónico editorial para el Centro Cultural UNSL:
 * Galerías panorámicas Swiper con miniaturas interactivas, lightbox accesible y fichas técnicas.
 */
get_header();

$slug_actual = get_post_field('post_name', get_queried_object_id());

if ($slug_actual === 'reservas') {
    $vista = 'reservas';
} elseif ($slug_actual === 'formulario') {
    $vista = 'formulario';
} else {
    $vista = 'espacios';
}

$url_base = home_url('/centro-cultural');
$img_dir  = get_template_directory_uri() . '/images/espacios/';

$tabs = array(
    'espacios' => array(
        'num'         => '01',
        'label'       => 'Espacios y equipamiento',
        'url'         => $url_base,
        'icono'       => 'museum',
        'h1'          => 'Centro Cultural UNSL',
        'descripcion' => 'Conocé la capacidad, dimensiones y equipamiento técnico del Auditorio Mauricio López, el Microcine y la Sala de Exposiciones.',
    ),
    'reservas' => array(
        'num'         => '02',
        'label'       => 'Disponibilidad de salas',
        'url'         => home_url('/centro-cultural/reservas'),
        'icono'       => 'calendar_month',
        'h1'          => 'Disponibilidad de salas',
        'descripcion' => 'Consultá la agenda de ocupación en tiempo real antes de iniciar tu solicitud de reserva.',
    ),
    'formulario' => array(
        'num'         => '03',
        'label'       => 'Solicitud de reserva',
        'url'         => home_url('/centro-cultural/formulario'),
        'icono'       => 'edit_document',
        'h1'          => 'Solicitud de reserva de espacios',
        'descripcion' => 'Completá el formulario en línea según la ordenanza vigente de la Secretaría de Extensión Universitaria.',
    ),
);

$actual = $tabs[$vista];

$espacios = array(
    array(
        'id'         => 'auditorio',
        'num'        => '01',
        'kicker'     => 'Inaugurado en 1987 · Sala principal',
        'titulo'     => 'Auditorio Mauricio López',
        'resumen'    => 'Principal sala de espectáculos, actos académicos, conciertos y congresos de la Universidad Nacional de San Luis.',
        'destacado'  => '430 butacas',
        'bg'         => 'bg-white',
        'imagenes'   => array(
            array('src' => $img_dir . 'AML0.jpg', 'alt' => 'Auditorio Mauricio López — Vista general de la sala'),
            array('src' => $img_dir . 'AML1.jpg', 'alt' => 'Auditorio Mauricio López — Escenario principal'),
            array('src' => $img_dir . 'AML2.jpg', 'alt' => 'Auditorio Mauricio López — Platea y butacas'),
            array('src' => $img_dir . 'AML3.jpg', 'alt' => 'Auditorio Mauricio López — Panorámica interior'),
        ),
        'specs'      => array(
            array('icon' => 'groups',       'label' => 'Capacidad',    'valor' => '430 butacas numeradas', 'highlight' => true),
            array('icon' => 'architecture', 'label' => 'Escenario',    'valor' => '12 m de boca × 6 m de fondo × 5 m de altura'),
            array('icon' => 'hearing',      'label' => 'Accesibilidad','valor' => 'Sistema de Aro Magnético instalado'),
            array('icon' => 'speaker',      'label' => 'Equipamiento', 'valor' => 'Climatización, sonido e iluminación profesional, pantalla gigante y camarines'),
        ),
    ),
    array(
        'id'         => 'microcine',
        'num'        => '02',
        'kicker'     => 'Proyecciones, ciclos y conferencias',
        'titulo'     => 'Microcine UNSL',
        'resumen'    => 'Espacio versátil de formato íntimo diseñado para ciclos de cine, charlas, defensas académicas y encuentros audiovisuales.',
        'destacado'  => '75 personas',
        'bg'         => 'bg-paper',
        'imagenes'   => array(
            array('src' => $img_dir . 'microcine.jpg', 'alt' => 'Microcine de la Universidad Nacional de San Luis'),
        ),
        'specs'      => array(
            array('icon' => 'chair',               'label' => 'Capacidad máxima', 'valor' => '75 personas (sillas movibles)', 'highlight' => true),
            array('icon' => 'movie',               'label' => 'Proyección',       'valor' => 'Sistema de proyección audiovisual de alta definición'),
            array('icon' => 'settings_input_hdmi', 'label' => 'Equipamiento',     'valor' => 'Ambiente climatizado, sonido e iluminación escénica'),
        ),
    ),
    array(
        'id'         => 'sala-exposiciones',
        'num'        => '03',
        'kicker'     => 'Artes visuales y muestras temporales',
        'titulo'     => 'Sala de Exposiciones',
        'resumen'    => 'Planta libre modular preparada para muestras pictóricas, fotográficas, escultóricas e instalaciones interdisciplinarias.',
        'destacado'  => '14 × 21 m',
        'bg'         => 'bg-white',
        'imagenes'   => array(
            array('src' => $img_dir . 'Sala_expo1.jpeg', 'alt' => 'Sala de Exposiciones UNSL — Vista principal'),
            array('src' => $img_dir . 'Sala_expo2.jpeg', 'alt' => 'Sala de Exposiciones UNSL — Módulos de exhibición'),
            array('src' => $img_dir . 'Sala_expo3.jpeg', 'alt' => 'Sala de Exposiciones UNSL — Iluminación de sala'),
            array('src' => $img_dir . 'Sala_expo4.jpeg', 'alt' => 'Sala de Exposiciones UNSL — Recorrido interior'),
            array('src' => $img_dir . 'Sala_expo5.jpeg', 'alt' => 'Sala de Exposiciones UNSL — Perspectiva general'),
        ),
        'specs'      => array(
            array('icon' => 'square_foot', 'label' => 'Dimensiones',  'valor' => '14 × 21 metros de superficie', 'highlight' => true),
            array('icon' => 'view_comfy',  'label' => 'Distribución', 'valor' => 'Cinco módulos fijos de 6 metros'),
            array('icon' => 'light_mode',  'label' => 'Iluminación',  'valor' => 'Grilla de luces instalada a 3 metros de altura'),
            array('icon' => 'tune',        'label' => 'Mobiliario',   'valor' => 'Paneles movibles adaptables a cada curaduría'),
        ),
    ),
);
?>

<main id="contenido" class="bg-white text-ink">

    <!-- Cabecera arquitectónica oscura -->
    <header class="dark-surface bg-ink text-white">
        <div class="mx-auto max-w-7xl px-4 pt-12 pb-10 sm:px-6 sm:pt-16 sm:pb-12 lg:px-8">

            <div class="grid grid-cols-1 items-end gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    
                    <h1 class="mt-3 font-sans text-3xl font-bold leading-[1.08] tracking-[-0.02em] text-white sm:text-5xl">
                        <?php echo esc_html($actual['h1']); ?>
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-neutral-300 sm:text-lg">
                        <?php echo esc_html($actual['descripcion']); ?>
                    </p>
                </div>

                <!-- Acceso a Ordenanza PDF -->
                <div class="lg:col-span-4 lg:flex lg:justify-end">
                    <a
                        href="http://seu.unsl.edu.ar/application/assets/doc/Ordenanza-USO-CENTRO-CULTURAL.pdf"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex w-full items-center justify-between gap-4 rounded-sm border border-white/20 bg-white/5 px-5 py-4 text-left transition-colors hover:border-seu hover:bg-seu lg:w-auto">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[22px] text-seu-light group-hover:text-white" aria-hidden="true">description</span>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-[0.14em] text-neutral-400 group-hover:text-white/85">Normativa vigente</span>
                                <span class="block text-sm font-bold text-white">Ordenanza de uso (PDF)</span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white" aria-hidden="true">open_in_new</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Navegación integrada de 3 vistas -->
        <nav aria-label="Secciones del Centro Cultural" class="border-t border-white/15 bg-black/25">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-3">
                    <?php foreach ($tabs as $key => $tab) :
                        $es_activa = ($key === $vista);
                    ?>
                        <a
                            href="<?php echo esc_url($tab['url']); ?>"
                            <?php echo $es_activa ? 'aria-current="page"' : ''; ?>
                            class="group relative flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4 text-sm font-bold transition-colors sm:border-b-0 sm:border-r sm:border-white/10 sm:first:border-l <?php echo $es_activa ? 'bg-white text-ink' : 'text-neutral-300 hover:bg-white/5 hover:text-white'; ?>">
                            <?php if ($es_activa) : ?>
                                <span class="pointer-events-none absolute inset-x-0 top-0 h-[3px] bg-seu" aria-hidden="true"></span>
                            <?php endif; ?>
                            <span class="flex items-center gap-3">
                                
                                <span class="material-symbols-outlined text-[19px] <?php echo $es_activa ? 'text-seu' : 'text-neutral-400 group-hover:text-white'; ?>" aria-hidden="true">
                                    <?php echo esc_html($tab['icono']); ?>
                                </span>
                                <span><?php echo esc_html($tab['label']); ?></span>
                            </span>
                            <span class="material-symbols-outlined text-[16px] <?php echo $es_activa ? 'text-seu' : 'text-neutral-500 transition-transform group-hover:translate-x-0.5 group-hover:text-white'; ?>" aria-hidden="true">
                                <?php echo $es_activa ? 'south' : 'arrow_forward'; ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </nav>
    </header>

    <?php if ($vista === 'espacios') : ?>

        <!-- Índice rápido de salas -->
        <div class="border-b border-neutral-200 bg-paper">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#52525b]">Recorrido por salas:</span>
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <?php foreach ($espacios as $esp) : ?>
                        <a
                            href="#<?php echo esc_attr($esp['id']); ?>"
                            class="inline-flex items-center gap-2 rounded-sm border border-neutral-300 bg-white px-3.5 py-1.5 text-xs font-bold text-ink transition-colors hover:border-seu hover:text-seu">
                            
                            <span><?php echo esc_html($esp['titulo']); ?></span>
                            <span class="hidden text-[#57575e] sm:inline">· <?php echo esc_html($esp['destacado']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Secciones editoriales a ancho completo para cada espacio -->
        <?php foreach ($espacios as $esp_index => $esp) :
            $total_imgs = count($esp['imagenes']);
            $cols_specs = count($esp['specs']) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4';
        ?>
            <section
                id="<?php echo esc_attr($esp['id']); ?>"
                aria-labelledby="titulo-<?php echo esc_attr($esp['id']); ?>"
                class="scroll-mt-24 border-b border-neutral-200 <?php echo esc_attr($esp['bg']); ?> py-14 sm:py-20">

                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                    <!-- Encabezado de sala -->
                    <div class="mb-8 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                        <div class="max-w-3xl">
                            <div class="flex items-center gap-3">
                                
                                <span class="h-5 w-px bg-neutral-300" aria-hidden="true"></span>
                                <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#52525b]">
                                    <?php echo esc_html($esp['kicker']); ?>
                                </span>
                            </div>

                            <h2 id="titulo-<?php echo esc_attr($esp['id']); ?>" class="mt-3 font-sans text-3xl font-bold tracking-[-0.02em] text-ink sm:text-4xl">
                                <?php echo esc_html($esp['titulo']); ?>
                            </h2>

                            <p class="mt-2.5 text-sm leading-relaxed text-[#404045] sm:text-base">
                                <?php echo esc_html($esp['resumen']); ?>
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-3">
                            <a
                                href="<?php echo esc_url($tabs['reservas']['url']); ?>"
                                class="inline-flex items-center gap-2 rounded-sm border border-ink bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-ink transition-colors hover:bg-ink hover:text-white">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_month</span>
                                <span>Ver fechas</span>
                            </a>
                            <a
                                href="<?php echo esc_url($tabs['formulario']['url']); ?>"
                                class="group inline-flex items-center gap-2 rounded-sm bg-seu px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-seu-dark">
                                <span>Solicitar sala</span>
                                <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Galería panorámica Swiper + tira de miniaturas interactivas -->
                    <div
                        class="cc-gallery-module"
                        data-gallery-id="gallery-<?php echo esc_attr($esp['id']); ?>"
                        role="region"
                        aria-roledescription="<?php echo $total_imgs > 1 ? 'carrusel de fotografías' : 'fotografía'; ?>"
                        aria-label="Galería fotográfica de <?php echo esc_attr($esp['titulo']); ?>">

                        <!-- Escenario principal -->
                        <div class="relative overflow-hidden rounded-sm border border-neutral-200 bg-ink">
                            <div class="swiper cc-main-swiper aspect-[16/9] max-h-[34rem] w-full">
                                <div class="swiper-wrapper">
                                    <?php foreach ($esp['imagenes'] as $img_idx => $img) : ?>
                                        <div class="swiper-slide h-full w-full">
                                            <img
                                                src="<?php echo esc_url($img['src']); ?>"
                                                alt="<?php echo esc_attr($img['alt']); ?>"
                                                class="h-full w-full object-cover"
                                                <?php echo ($esp_index === 0 && $img_idx === 0) ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Barra de control inferior sólida (contraste garantizado) -->
                            <div class="dark-surface flex flex-wrap items-center justify-between gap-3 border-t border-white/15 bg-ink px-4 py-3 text-white sm:px-6">
                                <p class="cc-slide-caption min-w-0 flex-1 truncate text-xs font-bold text-neutral-200 sm:text-sm" aria-live="polite">
                                    <?php echo esc_html($esp['imagenes'][0]['alt']); ?>
                                </p>

                                <div class="flex shrink-0 items-center gap-2">
                                    <?php if ($total_imgs > 1) : ?>
                                        <span class="cc-counter mr-1 text-xs font-bold tabular-nums text-neutral-300">
                                            01 / <?php echo esc_html(str_pad((string) $total_imgs, 2, '0', STR_PAD_LEFT)); ?>
                                        </span>

                                        <button
                                            type="button"
                                            class="cc-autoplay-btn flex size-9 items-center justify-center rounded-sm border border-white/20 text-neutral-200 transition-colors hover:border-white hover:bg-white/10 hover:text-white"
                                            aria-pressed="false"
                                            aria-label="Pausar presentación de <?php echo esc_attr($esp['titulo']); ?>">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">pause</span>
                                        </button>

                                        <button
                                            type="button"
                                            class="cc-prev-btn flex size-9 items-center justify-center rounded-sm border border-white/20 text-white transition-colors hover:border-seu hover:bg-seu"
                                            aria-label="Fotografía anterior de <?php echo esc_attr($esp['titulo']); ?>">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                                        </button>

                                        <button
                                            type="button"
                                            class="cc-next-btn flex size-9 items-center justify-center rounded-sm border border-white/20 text-white transition-colors hover:border-seu hover:bg-seu"
                                            aria-label="Siguiente fotografía de <?php echo esc_attr($esp['titulo']); ?>">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                                        </button>
                                    <?php endif; ?>

                                    <button
                                        type="button"
                                        class="cc-zoom-btn flex size-9 items-center justify-center rounded-sm border border-white/20 text-neutral-200 transition-colors hover:border-white hover:bg-white hover:text-ink"
                                        aria-label="Ampliar fotografía actual de <?php echo esc_attr($esp['titulo']); ?>">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_full</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tira de miniaturas interactivas (solo si hay más de 1 foto) -->
                        <?php if ($total_imgs > 1) : ?>
                            <div class="swiper cc-thumbs-swiper mt-3">
                                <div class="swiper-wrapper">
                                    <?php foreach ($esp['imagenes'] as $img_idx => $img) : ?>
                                        <div class="swiper-slide">
                                            <button
                                                type="button"
                                                class="cc-thumb-btn relative block aspect-[16/10] w-full overflow-hidden rounded-sm border-2 transition-all <?php echo $img_idx === 0 ? 'border-seu opacity-100' : 'border-transparent opacity-65 hover:opacity-100'; ?>"
                                                aria-label="Ver fotografía <?php echo esc_attr($img_idx + 1); ?> de <?php echo esc_attr($esp['titulo']); ?>">
                                                <img
                                                    src="<?php echo esc_url($img['src']); ?>"
                                                    alt=""
                                                    loading="lazy"
                                                    class="h-full w-full object-cover">
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- Grilla horizontal de especificaciones técnicas -->
                    <dl class="mt-9 grid grid-cols-1 gap-6 sm:grid-cols-2 <?php echo esc_attr($cols_specs); ?>">
                        <?php foreach ($esp['specs'] as $spec) :
                            $es_destacado = !empty($spec['highlight']);
                        ?>
                            <div class="border-t-2 <?php echo $es_destacado ? 'border-seu' : 'border-neutral-300'; ?> pt-4">
                                <dt class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-[#52525b]">
                                    <span class="material-symbols-outlined text-[18px] text-seu" aria-hidden="true"><?php echo esc_html($spec['icon']); ?></span>
                                    <span><?php echo esc_html($spec['label']); ?></span>
                                </dt>
                                <dd class="mt-2 <?php echo $es_destacado ? 'text-lg font-bold text-ink' : 'text-sm leading-relaxed text-[#2a2a2e]'; ?>">
                                    <?php echo esc_html($spec['valor']); ?>
                                </dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                </div>
            </section>
        <?php endforeach; ?>

        <!-- Banda final: Proceso de reserva en 3 pasos -->
        <section aria-labelledby="proceso-reserva-heading" class="dark-surface bg-ink py-14 text-white sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-seu-light">
                            Gestión en línea
                        </p>
                        <h2 id="proceso-reserva-heading" class="mt-2 font-sans text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            ¿Cómo reservar un espacio del Centro Cultural?
                        </h2>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="<?php echo esc_url($tabs['reservas']['url']); ?>" class="inline-flex items-center gap-2 rounded-sm border border-white/30 px-5 py-3 text-sm font-bold text-white transition-colors hover:border-white hover:bg-white/10">
                                <span>Consultar disponibilidad</span>
                            </a>
                            <a href="<?php echo esc_url($tabs['formulario']['url']); ?>" class="group inline-flex items-center gap-2 rounded-sm bg-seu px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-seu-light">
                                <span>Iniciar solicitud</span>
                                <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <ol class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:col-span-7">
                        <li class="rounded-sm border border-white/15 bg-white/[0.04] p-5">
                            <span class="block text-xs font-bold tabular-nums text-seu-light">PASO 1</span>
                            <strong class="mt-1.5 block text-base font-bold text-white">Verificá fechas</strong>
                            <p class="mt-1 text-xs leading-relaxed text-neutral-300">Revisá el calendario de ocupación por sala, día y horario.</p>
                        </li>
                        <li class="rounded-sm border border-white/15 bg-white/[0.04] p-5">
                            <span class="block text-xs font-bold tabular-nums text-seu-light">PASO 2</span>
                            <strong class="mt-1.5 block text-base font-bold text-white">Completá los datos</strong>
                            <p class="mt-1 text-xs leading-relaxed text-neutral-300">Detallá tu actividad, horarios de armado y requerimientos técnicos.</p>
                        </li>
                        <li class="rounded-sm border border-white/15 bg-white/[0.04] p-5">
                            <span class="block text-xs font-bold tabular-nums text-seu-light">PASO 3</span>
                            <strong class="mt-1.5 block text-base font-bold text-white">Confirmación SEU</strong>
                            <p class="mt-1 text-xs leading-relaxed text-neutral-300">Recibirás la respuesta oficial por correo dentro de las 75 horas hábiles.</p>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- Visor Lightbox accesible (nativo <dialog>) -->
        <dialog id="cc-lightbox" class="m-auto w-[94vw] max-w-5xl rounded-sm bg-ink p-0 text-white shadow-2xl backdrop:bg-black/85">
            <div class="flex items-center justify-between border-b border-white/15 px-5 py-3.5">
                <p id="cc-lightbox-caption" class="truncate text-sm font-bold text-neutral-200"></p>
                <button
                    type="button"
                    id="cc-lightbox-close"
                    class="flex size-9 shrink-0 items-center justify-center rounded-sm border border-white/20 text-white transition-colors hover:border-seu hover:bg-seu"
                    aria-label="Cerrar imagen ampliada">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>
            <div class="flex max-h-[80vh] items-center justify-center bg-black p-3 sm:p-5">
                <img id="cc-lightbox-img" src="" alt="" class="max-h-[74vh] w-auto max-w-full object-contain">
            </div>
        </dialog>

    <?php elseif ($vista === 'reservas') : ?>

        <section class="bg-white py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <?php get_template_part('template-parts/components/calendario-centro-cultural'); ?>

                <div class="mt-10 flex flex-col justify-between gap-4 rounded-sm border border-neutral-200 border-l-4 border-l-seu bg-paper p-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-base font-bold text-ink">¿Encontraste la fecha disponible para tu actividad?</p>
                        <p class="mt-1 text-sm text-[#404045]">Continuá al formulario para enviar tu solicitud formal de reserva.</p>
                    </div>
                    <a
                        href="<?php echo esc_url($tabs['formulario']['url']); ?>"
                        class="group inline-flex w-fit shrink-0 items-center gap-2 rounded-sm bg-seu px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-seu-dark">
                        <span>Ir al formulario de solicitud</span>
                        <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>

    <?php elseif ($vista === 'formulario') : ?>

        <section class="bg-white py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <?php get_template_part('template-parts/components/form-centro-cultural'); ?>
            </div>
        </section>

    <?php endif; ?>

</main>

<?php if ($vista === 'espacios') : ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const lightbox      = document.getElementById('cc-lightbox');
        const lightboxImg   = document.getElementById('cc-lightbox-img');
        const lightboxCap   = document.getElementById('cc-lightbox-caption');
        const lightboxClose = document.getElementById('cc-lightbox-close');

        function abrirLightbox(src, alt) {
            if (!lightbox || !lightboxImg) return;
            lightboxImg.src = src;
            lightboxImg.alt = alt || '';
            if (lightboxCap) lightboxCap.textContent = alt || '';
            lightbox.showModal();
        }

        if (lightboxClose && lightbox) {
            lightboxClose.addEventListener('click', () => lightbox.close());
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) lightbox.close();
            });
        }

        const modules = document.querySelectorAll('.cc-gallery-module');
        const pad2 = (n) => String(n).padStart(2, '0');

        modules.forEach((mod) => {
            const mainEl    = mod.querySelector('.cc-main-swiper');
            const thumbsEl  = mod.querySelector('.cc-thumbs-swiper');
            const prevBtn   = mod.querySelector('.cc-prev-btn');
            const nextBtn   = mod.querySelector('.cc-next-btn');
            const toggleBtn = mod.querySelector('.cc-autoplay-btn');
            const zoomBtn   = mod.querySelector('.cc-zoom-btn');
            const counterEl = mod.querySelector('.cc-counter');
            const captionEl = mod.querySelector('.cc-slide-caption');
            const slides    = mainEl ? mainEl.querySelectorAll('.swiper-slide') : [];

            if (!mainEl || slides.length === 0) return;

            function getActiveImg() {
                const activeSlide = mainEl.querySelector('.swiper-slide-active img') || slides[0].querySelector('img');
                return activeSlide;
            }

            if (zoomBtn) {
                zoomBtn.addEventListener('click', () => {
                    const img = getActiveImg();
                    if (img) abrirLightbox(img.src, img.alt);
                });
            }

            if (slides.length <= 1 || typeof Swiper === 'undefined') return;

            let thumbsSwiper = null;
            const thumbButtons = thumbsEl ? thumbsEl.querySelectorAll('.cc-thumb-btn') : [];

            if (thumbsEl) {
                thumbsSwiper = new Swiper(thumbsEl, {
                    spaceBetween: 10,
                    slidesPerView: 3,
                    watchSlidesProgress: true,
                    breakpoints: {
                        640:  { slidesPerView: 4 },
                        1024: { slidesPerView: Math.min(5, slides.length) },
                    },
                });
            }

            function syncUI(realIdx) {
                if (counterEl) {
                    counterEl.textContent = pad2(realIdx + 1) + ' / ' + pad2(slides.length);
                }
                const targetImg = slides[realIdx] ? slides[realIdx].querySelector('img') : null;
                if (captionEl && targetImg) {
                    captionEl.textContent = targetImg.alt || '';
                }
                thumbButtons.forEach((btn, idx) => {
                    const isActive = idx === realIdx;
                    btn.classList.toggle('border-seu', isActive);
                    btn.classList.toggle('opacity-100', isActive);
                    btn.classList.toggle('border-transparent', !isActive);
                    btn.classList.toggle('opacity-65', !isActive);
                });
            }

            const mainSwiper = new Swiper(mainEl, {
                loop: true,
                grabCursor: true,
                speed: prefersReducedMotion ? 0 : 500,
                a11y: {
                    enabled: true,
                    prevSlideMessage: 'Fotografía anterior',
                    nextSlideMessage: 'Siguiente fotografía',
                },
                navigation: {
                    nextEl: nextBtn,
                    prevEl: prevBtn,
                },
                autoplay: prefersReducedMotion ? false : {
                    delay: 5500,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                on: {
                    slideChange: function() {
                        syncUI(this.realIndex);
                    },
                },
            });

            thumbButtons.forEach((btn, idx) => {
                btn.addEventListener('click', () => {
                    mainSwiper.slideToLoop(idx);
                });
            });

            if (toggleBtn) {
                let isPaused = prefersReducedMotion;
                const icon = toggleBtn.querySelector('.material-symbols-outlined');

                function updatePlayState() {
                    toggleBtn.setAttribute('aria-pressed', String(isPaused));
                    toggleBtn.setAttribute('aria-label', isPaused ? 'Reanudar presentación' : 'Pausar presentación');
                    if (icon) icon.textContent = isPaused ? 'play_arrow' : 'pause';
                }

                updatePlayState();

                toggleBtn.addEventListener('click', () => {
                    if (!mainSwiper.autoplay) return;
                    if (isPaused) {
                        mainSwiper.autoplay.start();
                        isPaused = false;
                    } else {
                        mainSwiper.autoplay.stop();
                        isPaused = true;
                    }
                    updatePlayState();
                });
            }
        });
    });
</script>
<?php endif; ?>

<?php get_footer(); ?>
