<?php

/**
 * Template Name: Página centro cultural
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

$tabs = array(
    'espacios' => array(
        'label'       => 'Espacios y equipamiento',
        'url'         => $url_base,
        'icono'       => 'museum',
        'h1'          => 'Centro Cultural UNSL',
        'descripcion' => 'Conocé la capacidad, dimensiones y equipamiento técnico del Auditorio Mauricio López, el Microcine y la Sala de Exposiciones.',
    ),
    'reservas' => array(
        'label'       => 'Disponibilidad de salas',
        'url'         => home_url('/centro-cultural/reservas'),
        'icono'       => 'calendar_month',
        'h1'          => 'Disponibilidad de salas',
        'descripcion' => 'Consultá la agenda de ocupación del Centro Cultural UNSL antes de iniciar tu solicitud de reserva.',
    ),
    'formulario' => array(
        'label'       => 'Formulario de solicitud',
        'url'         => home_url('/centro-cultural/formulario'),
        'icono'       => 'edit_document',
        'h1'          => 'Solicitud de reserva de espacios',
        'descripcion' => 'Completá el formulario en línea según la normativa vigente de la Secretaría de Extensión Universitaria (SEU) para el uso de espacios.',
    ),
);

$actual = $tabs[$vista];
?>

<main id="contenido" class="bg-paper py-16 text-ink sm:py-24" style="font-family: 'Poppins', sans-serif;">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- CABECERA CONTEXTUAL PARA SEO -->
        <header class="mb-10 pb-8">
            <div class="flex flex-col justify-between gap-8 lg:flex-row lg:items-end">
                <div class="max-w-3xl">
                    <span class="block text-xs font-medium uppercase tracking-[0.2em] text-seu">
                        Centro Cultural UNSL · SEU
                    </span>
                    <h1 class="mt-2 font-sans text-4xl font-light tracking-tight text-ink sm:text-5xl lg:text-6xl">
                        <?php echo esc_html($actual['h1']); ?>
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-neutral-600 sm:text-lg">
                        <?php echo esc_html($actual['descripcion']); ?>
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="http://seu.unsl.edu.ar/application/assets/doc/Ordenanza-USO-CENTRO-CULTURAL.pdf" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-3 bg-seu px-6 py-3.5 text-sm font-medium text-white transition hover:bg-seu">
                        <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]" aria-hidden="true">description</span>
                        <span>Leer normativa completa</span>
                        <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">north_east</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- NAVEGACIÓN POR PESTAÑAS (ENLACES REALES INDEXABLES) -->
        <nav aria-label="Secciones del Centro Cultural" class="mb-14 grid grid-cols-1 gap-px border border-neutral-200 bg-neutral-200 sm:grid-cols-3">
            <?php foreach ($tabs as $key => $tab) :
                $es_activa = ($key === $vista);
            ?>
                <a
                    href="<?php echo esc_url($tab['url']); ?>"
                    <?php echo $es_activa ? 'aria-current="page"' : ''; ?>
                    class="group flex items-center justify-between gap-3 px-6 py-4 text-sm font-medium transition-colors <?php echo $es_activa ? 'bg-seu text-white' : 'bg-white text-neutral-600 hover:bg-neutral-50 hover:text-seu'; ?>">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300] <?php echo $es_activa ? 'text-white' : 'text-neutral-400 group-hover:text-seu'; ?>" aria-hidden="true">
                            <?php echo esc_html($tab['icono']); ?>
                        </span>
                        <span><?php echo esc_html($tab['label']); ?></span>
                    </span>
                    <?php if ($es_activa) : ?>
                        <span class="h-1.5 w-1.5 bg-white" aria-hidden="true"></span>
                    <?php else : ?>
                        <span class="material-symbols-outlined text-[16px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:text-seu" aria-hidden="true">east</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- CONTENIDO SEGÚN LA URL ACTIVA -->
        <?php if ($vista === 'espacios') : ?>

            <div class="mb-16 space-y-12">

                <!-- 01. AUDITORIO MAURICIO LÓPEZ -->
                <article class="grid grid-cols-1 border border-neutral-200 bg-white lg:grid-cols-12">
                    <div class="flex flex-col justify-between border-b border-neutral-200 p-8 sm:p-10 lg:order-1 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div>
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-seu">Inaugurado en 1987</span>
                            <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl">
                                Auditorio Mauricio López
                            </h2>
                        </div>

                        <ul class="mt-8 divide-y divide-neutral-200 border-t border-neutral-200">
                            <li class="flex items-start gap-4 py-4">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">groups</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Capacidad</strong>
                                    <span class="mt-0.5 block text-sm text-ink">430 butacas.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4 py-4">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">architecture</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Escenario</strong>
                                    <span class="mt-0.5 block text-sm text-ink">12m de boca x 6m de fondo x 5m de altura.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4 pt-4">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">speaker</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Equipamiento</strong>
                                    <span class="mt-0.5 block text-sm leading-relaxed text-ink">Sistema de Aro Magnético, ambiente climatizado, sonido e iluminación, pantalla gigante y camarines.</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="espacio-galeria-wrapper flex flex-col lg:order-2 lg:col-span-7">
                        <div class="relative h-72 w-full flex-1 bg-neutral-100 sm:h-96 lg:min-h-[26rem]">
                            <div class="swiper galeria-espacio h-full w-full">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/AML0.jpg'); ?>" alt="Auditorio Mauricio López UNSL" class="h-full w-full object-cover">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/AML1.jpg'); ?>" alt="Escenario Auditorio Mauricio López" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/AML2.jpg'); ?>" alt="Platea y butacas del Auditorio" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/AML3.jpg'); ?>" alt="Vista general del Auditorio Mauricio López" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="espacio-controles flex items-center justify-between border-t border-neutral-200 bg-white px-6 py-3.5">
                            <div class="espacio-pagination text-sm font-medium tabular-nums tracking-widest text-neutral-500"></div>
                            <div class="flex items-center gap-2">
                                <button type="button" aria-label="Imagen anterior del Auditorio" class="espacio-prev flex size-10 items-center justify-center border border-neutral-200 text-ink transition hover:border-seu hover:bg-seu hover:text-white">
                                    <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]">west</span>
                                </button>
                                <button type="button" aria-label="Siguiente imagen del Auditorio" class="espacio-next flex size-10 items-center justify-center border border-neutral-200 text-ink transition hover:border-seu hover:bg-seu hover:text-white">
                                    <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]">east</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 02. MICROCINE -->
                <article class="grid grid-cols-1 border border-neutral-200 bg-seu text-white lg:grid-cols-12">
                    <div class="espacio-galeria-wrapper flex flex-col border-b border-white/15 lg:order-1 lg:col-span-7 lg:border-b-0 lg:border-r">
                        <div class="relative h-72 w-full flex-1 bg-neutral-900 sm:h-96 lg:min-h-[26rem]">
                            <div class="swiper galeria-espacio h-full w-full">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/microcine.jpg'); ?>" alt="Microcine UNSL" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="espacio-controles flex items-center justify-between border-t border-white/15 bg-seu px-6 py-3.5">
                            <div class="espacio-pagination text-sm font-medium tabular-nums tracking-widest text-white/75"></div>
                            <div class="flex items-center gap-2">
                                <button type="button" aria-label="Imagen anterior del Microcine" class="espacio-prev flex size-10 items-center justify-center border border-white/25 text-white transition hover:border-white hover:bg-white hover:text-neutral-950">
                                    <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]">west</span>
                                </button>
                                <button type="button" aria-label="Siguiente imagen del Microcine" class="espacio-next flex size-10 items-center justify-center border border-white/25 text-white transition hover:border-white hover:bg-white hover:text-neutral-950">
                                    <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]">east</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between p-8 sm:p-10 lg:order-2 lg:col-span-5">
                        <div>
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-white/75">Proyecciones y conferencias</span>
                            <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-white sm:text-4xl">
                                Microcine
                            </h2>
                        </div>

                        <ul class="mt-8 divide-y divide-white/15 border-t border-white/15">
                            <li class="flex items-start gap-4 py-4">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-white/75 [font-variation-settings:'wght'_200]" aria-hidden="true">chair</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-white/75">Capacidad máxima</strong>
                                    <span class="mt-0.5 block text-sm text-white">75 personas (sillas movibles).</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4 pt-4">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-white/75 [font-variation-settings:'wght'_200]" aria-hidden="true">settings_input_hdmi</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-white/75">Equipamiento</strong>
                                    <span class="mt-0.5 block text-sm leading-relaxed text-white">Ambiente climatizado, servicios de sonido, iluminación y proyección audiovisual.</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </article>

                <!-- 03. SALA DE EXPOSICIONES -->
                <article class="grid grid-cols-1 border border-neutral-200 bg-white lg:grid-cols-12">
                    <div class="flex flex-col justify-between border-b border-neutral-200 p-8 sm:p-10 lg:order-1 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div>
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-seu">Arte y exhibiciones</span>
                            <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl">
                                Sala de Exposiciones
                            </h2>
                        </div>

                        <ul class="mt-8 divide-y divide-neutral-200 border-t border-neutral-200">
                            <li class="flex items-start gap-4 py-3.5">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">square_foot</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Dimensiones</strong>
                                    <span class="mt-0.5 block text-sm text-ink">14 x 21m.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4 py-3.5">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">view_comfy</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Distribución</strong>
                                    <span class="mt-0.5 block text-sm text-ink">Cinco módulos fijos de 6m.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4 py-3.5">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">light_mode</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Iluminación</strong>
                                    <span class="mt-0.5 block text-sm text-ink">Grilla de luces a los 3m.</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4 pt-3.5">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[22px] text-neutral-500 [font-variation-settings:'wght'_200]" aria-hidden="true">tune</span>
                                <div>
                                    <strong class="block text-xs font-medium uppercase tracking-wider text-neutral-500">Mobiliario</strong>
                                    <span class="mt-0.5 block text-sm text-ink">Paneles movibles.</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="espacio-galeria-wrapper flex flex-col lg:order-2 lg:col-span-7">
                        <div class="relative h-72 w-full flex-1 bg-neutral-100 sm:h-96 lg:min-h-[26rem]">
                            <div class="swiper galeria-espacio h-full w-full">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/Sala_expo1.jpeg'); ?>" alt="Sala de Exposiciones UNSL 1" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/Sala_expo2.jpeg'); ?>" alt="Sala de Exposiciones UNSL 2" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/Sala_expo3.jpeg'); ?>" alt="Sala de Exposiciones UNSL 3" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/Sala_expo4.jpeg'); ?>" alt="Sala de Exposiciones UNSL 4" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                    <div class="swiper-slide h-full w-full">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/espacios/Sala_expo5.jpeg'); ?>" alt="Sala de Exposiciones UNSL 5" class="h-full w-full object-cover" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="espacio-controles flex items-center justify-between border-t border-neutral-200 bg-white px-6 py-3.5">
                            <div class="espacio-pagination text-sm font-medium tabular-nums tracking-widest text-neutral-500"></div>
                            <div class="flex items-center gap-2">
                                <button type="button" aria-label="Imagen anterior de la Sala de Exposiciones" class="espacio-prev flex size-10 items-center justify-center border border-neutral-200 text-ink transition hover:border-seu hover:bg-seu hover:text-white">
                                    <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]">west</span>
                                </button>
                                <button type="button" aria-label="Siguiente imagen de la Sala de Exposiciones" class="espacio-next flex size-10 items-center justify-center border border-neutral-200 text-ink transition hover:border-seu hover:bg-seu hover:text-white">
                                    <span class="material-symbols-outlined text-[20px] [font-variation-settings:'wght'_300]">east</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

            </div>

            <!-- Enlazado interno al siguiente paso -->
            <div class="flex flex-col justify-between gap-6 border border-neutral-200 bg-white p-8 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-sans text-xl font-light text-ink">¿Querés solicitar un espacio?</h2>
                    <p class="mt-1 text-sm text-neutral-600">Revisá primero las fechas libres en el calendario o completá el formulario de reserva.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="<?php echo esc_url($tabs['reservas']['url']); ?>" class="inline-flex items-center gap-2 border border-neutral-950 px-5 py-3 text-sm font-medium text-ink transition hover:bg-seu hover:text-white">
                        <span>Ver disponibilidad</span>
                    </a>
                    <a href="<?php echo esc_url($tabs['formulario']['url']); ?>" class="inline-flex items-center gap-2 bg-seu px-5 py-3 text-sm font-medium text-white transition hover:bg-seu">
                        <span>Solicitar reserva</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">east</span>
                    </a>
                </div>
            </div>

        <?php elseif ($vista === 'reservas') : ?>

            <section class="border border-neutral-200 bg-white p-6 sm:p-10">
                <?php get_template_part('template-parts/components/calendario-centro-cultural'); ?>

                <div class="mt-10 flex flex-col justify-between gap-4 border-t border-neutral-200 pt-8 sm:flex-row sm:items-center">
                    <p class="text-sm text-neutral-600">¿Encontraste la fecha disponible para tu actividad?</p>
                    <a href="<?php echo esc_url($tabs['formulario']['url']); ?>" class="inline-flex w-fit items-center gap-2 bg-seu px-6 py-3 text-sm font-medium text-white transition hover:bg-seu">
                        <span>Ir al formulario de solicitud</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">east</span>
                    </a>
                </div>
            </section>

        <?php elseif ($vista === 'formulario') : ?>

            <section class="border border-neutral-200 bg-white p-8 sm:p-12">
                <?php get_template_part('template-parts/components/form-centro-cultural'); ?>
            </section>

        <?php endif; ?>

    </div>
</main>

<?php if ($vista === 'espacios') : ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const wrappers = document.querySelectorAll('.espacio-galeria-wrapper');

        wrappers.forEach(wrapper => {
            const galeria    = wrapper.querySelector('.galeria-espacio');
            const controles  = wrapper.querySelector('.espacio-controles');
            const nextBtn    = wrapper.querySelector('.espacio-next');
            const prevBtn    = wrapper.querySelector('.espacio-prev');
            const pagination = wrapper.querySelector('.espacio-pagination');

            if (!galeria) return;

            const totalSlides = galeria.querySelectorAll('.swiper-slide').length;

            // Si el espacio tiene 1 sola foto (ej. Microcine), ocultamos la barra de controles
            if (totalSlides <= 1) {
                if (controles) controles.classList.add('hidden');
                return;
            }

            new Swiper(galeria, {
                loop: true,
                grabCursor: true,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                pagination: {
                    el: pagination,
                    type: 'fraction',
                    formatFractionCurrent: n => String(n).padStart(2, '0'),
                    formatFractionTotal: n => String(n).padStart(2, '0'),
                },
                navigation: {
                    nextEl: nextBtn,
                    prevEl: prevBtn,
                },
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: true,
                }
            });
        });
    });
</script>
<?php endif; ?>

<?php get_footer(); ?>