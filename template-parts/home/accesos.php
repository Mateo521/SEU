<?php
/**
 * Componente: Atención Institucional + Red de Organismos Vinculados
 * Banda compacta de consultas y servicios + galería limpia de instituciones asociadas (sin grillas repetidas).
 */

$sitios_relacionados = array(
    array(
        'nombre' => 'Ministerio de Cultura',
        'logo'   => 'Ministerio_de_Cultura.jpg',
        'url'    => 'https://www.argentina.gob.ar/cultura',
    ),
    array(
        'nombre' => 'Políticas Universitarias (SPU)',
        'logo'   => 'SPU.jpg',
        'url'    => 'https://www.argentina.gob.ar/educacion/universidades',
    ),
    array(
        'nombre' => 'REXUNI',
        'logo'   => 'REXUNI.png',
        'url'    => 'https://rexuni.cin.edu.ar/',
    ),
    array(
        'nombre' => 'Museo Bellas Artes',
        'logo'   => 'Museo_Bellas_Artes.jpg',
        'url'    => 'https://www.bellasartes.gob.ar/',
    ),
    array(
        'nombre' => 'INAMU',
        'logo'   => 'INAMU.png',
        'url'    => 'https://inamu.musica.ar/',
    ),
    array(
        'nombre' => 'Instituto Nacional del Teatro',
        'logo'   => 'INT.jpg',
        'url'    => 'https://inteatro.ar/',
    ),
    array(
        'nombre' => 'AUGM',
        'logo'   => 'AUGM.png',
        'url'    => 'https://grupomontevideo.org/',
    ),
    array(
        'nombre' => 'Fondo Nacional de las Artes',
        'logo'   => 'Fondo_Nacional_de_Bellas_Artes.jpg',
        'url'    => 'https://www.argentina.gob.ar/cultura/fna',
    ),
);
?>

<section id="atencion-red" aria-labelledby="red-heading" class="border-t border-neutral-200 bg-white py-16 text-ink sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    
        <div class="flex flex-col justify-between gap-6 rounded-sm border border-neutral-200   bg-paper p-6 sm:p-8 lg:flex-row lg:items-center">
            <div class="max-w-xl">
                
                <h2 class="mt-1.5 font-sans text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                    ¿Necesitás hacer una consulta o trámite en la SEU?
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#404045]">
                    2° Piso del Edificio Rectorado (Ala A) · Internos 5123 y 5321 · <a href="mailto:seu.unsl@gmail.com" class="font-bold text-seu hover:underline">seu.unsl@gmail.com</a>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="<?php echo esc_url(home_url('/contacto')); ?>"
                    class="group inline-flex items-center gap-2 rounded-sm bg-seu px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-seu-dark">
                    <span>Contacto</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                </a>
                <a
                    href="https://dospu.unsl.edu.ar/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-sm border border-ink bg-white px-5 py-3 text-sm font-bold text-ink transition-colors hover:bg-ink hover:text-white">
                    <span>Puerta DOSPU</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                </a>
            </div>
        </div>

        <!-- Galería aireada de organismos y redes vinculadas -->
        <div class="mt-14">
            <div class="mb-6 flex flex-col justify-between gap-2 border-b border-neutral-200 pb-4 sm:flex-row sm:items-end">
                <h2 id="red-heading" class="font-sans text-xl font-bold tracking-tight text-ink sm:text-2xl">
                    Redes y organismos vinculados
                </h2>
                
            </div>

            <ul class="grid grid-cols-2 gap-x-6 gap-y-8 sm:grid-cols-4 lg:grid-cols-8">
                <?php foreach ($sitios_relacionados as $sitio) : ?>
                    <li>
                        <a
                            href="<?php echo esc_url($sitio['url']); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex flex-col items-center text-center focus-visible:rounded-sm">
                            <div class="flex h-16 w-full items-center justify-center rounded-sm border border-neutral-200 bg-white p-2.5 transition-colors group-hover:border-seu">
                                <img
                                    src="<?php echo esc_url(get_template_directory_uri() . '/images/logos/' . $sitio['logo']); ?>"
                                    alt="Logo <?php echo esc_attr($sitio['nombre']); ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain opacity-90 transition-opacity group-hover:opacity-100">
                            </div>
                            <span class="mt-2.5 text-xs font-bold leading-snug text-[#404045] transition-colors group-hover:text-seu">
                                <?php echo esc_html($sitio['nombre']); ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</section>
