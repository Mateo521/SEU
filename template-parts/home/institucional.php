<?php

/**
 * Componente: Institucional y CAEX (Basado en estructura original, estilo editorial)
 */

$dependencias_unsl = array(
    array('sigla' => 'UNSL',   'color' => '#1F2449'),
    array('sigla' => 'FQByF',  'color' => '#008D3B'),
    array('sigla' => 'FCS',    'color' => '#A5C614'),
    array('sigla' => 'FaPsi',  'color' => '#F4B318'),
    array('sigla' => 'FCH',    'color' => '#ED6F03'),
    array('sigla' => 'FCFMyN', 'color' => '#E42420'),
    array('sigla' => 'IPAU',   'color' => '#972F70'),
    array('sigla' => 'FCEJS',  'color' => '#502773'),
    array('sigla' => 'FICA',   'color' => '#4B707F'),
    array('sigla' => 'FTU',    'color' => '#996A16'),
);
?>

<section id="institucional" class="border-t border-neutral-200 bg-seu  text-white ">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-px border border-neutral-800 bg-white/15 md:grid-cols-2">

            <!-- BLOQUE 1: INSTITUCIONAL -->
            <a href="<?php echo esc_url(home_url('/institucional')); ?>" title="Organigrama de la SEU" class="group relative flex min-h-[16rem] flex-col justify-between bg-neutral-950 p-8 transition-colors duration-300 hover:bg-seu sm:p-10">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img
                            src="<?php echo esc_url(get_template_directory_uri() . '/logo-seu-blanco.png'); ?>"
                            alt="Escudo SEU"
                            class="h-11 w-auto shrink-0 object-contain opacity-95 transition-transform duration-300">
                        <span class="text-[11px] font-medium uppercase tracking-[0.2em] text-white/60 transition-colors group-hover:text-white/85">
                            Organigrama y gestión
                        </span>
                    </div>
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-white/50 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]">
                        north_east
                    </span>
                </div>

                <div class="mt-10">
                    <h2 class="font-sans text-2xl font-light uppercase tracking-wide text-white sm:text-3xl">
                        Institucional
                    </h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-neutral-300 transition-colors group-hover:text-white/90">
                        Función, misión y equipo de gestión extensionista
                    </p>
                </div>
            </a>

            <!-- BLOQUE 2: CAEX (con guarda de colores de la UNSL integrada) -->
            <a href="<?php echo esc_url(home_url('/caex')); ?>" title="Comisión asesora de extensión universitaria" class="group relative flex min-h-[16rem] flex-col justify-between bg-neutral-950 p-8 transition-colors duration-300 hover:bg-neutral-900 sm:p-10">
                <!-- Guarda cromática de dependencias UNSL en el borde superior -->
                <div class="absolute inset-x-0 top-0 flex h-2" aria-hidden="true">
                    <?php foreach ($dependencias_unsl as $dep) : ?>
                        <span class="flex-1" style="background-color: <?php echo esc_attr($dep['color']); ?>;" title="<?php echo esc_attr($dep['sigla']); ?>"></span>
                    <?php endforeach; ?>
                </div>

                <div class="flex items-start justify-between gap-4 pt-2">
                    <span class="text-[11px] font-medium uppercase tracking-[0.2em] text-white/60 transition-colors group-hover:text-white/85">
                        Representación de facultades
                    </span>
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-white/50 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]">
                        north_east
                    </span>
                </div>

                <div class="mt-10">
                    <h2 class="font-sans text-2xl font-light uppercase tracking-wide text-white sm:text-3xl">
                        CAEX
                    </h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-neutral-300 transition-colors group-hover:text-white/90">
                        Comisión asesora de extensión universitaria
                    </p>
                </div>
            </a>

        </div>

    </div>
</section>