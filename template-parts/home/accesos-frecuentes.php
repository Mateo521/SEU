<?php

/**
 * Componente: Accesos frecuentes de proyectos (Accesible, sin texto sobre imágenes)
 */
?>

<section id="accesos-frecuentes" class="border-t border-neutral-200 bg-paper py-16 text-ink sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Encabezado editorial -->
        <div class="mb-10 flex flex-col justify-between gap-4 border-b border-neutral-300 pb-6 sm:flex-row sm:items-end">
            <div>

                <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Accesos frecuentes
                </h2>
            </div>
            <a href="<?php echo esc_url(home_url('/proyectos')); ?>" class="group inline-flex items-center gap-1.5 border-b border-neutral-900 pb-0.5 text-sm font-medium text-ink transition hover:border-seu hover:text-seu">
                <span>Todos los proyectos</span>
                <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">north_east</span>
            </a>
        </div>

        <!-- Grilla 4 columnas (3 verticales + 1 columna apilada de 2 bloques) -->
        <div class="grid grid-cols-1 gap-px border border-neutral-200 bg-neutral-200 sm:grid-cols-2 lg:grid-cols-4">

            <!-- 1. PEII -->
            <a href="<?php echo esc_url(home_url('/proyectos/peii')); ?>" class="group flex min-h-[8rem] flex-col justify-between bg-white p-7 transition-colors duration-300 hover:bg-seu hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-seu sm:p-8">
                <div class="flex items-start justify-between">

                    <!--span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                        north_east
                    </span-->
                </div>

                <div class="mt-12">
                    <span class="block font-sans text-4xl font-light tracking-tight text-seu transition-colors group-hover:text-white">
                        PEII
                    </span>
                    <h3 class="mt-3 text-base font-medium leading-snug text-ink transition-colors group-hover:text-white">
                        Proyectos de Extensión de Interés Institucional
                    </h3>
                </div>
            </a>

            <!-- 2. PEIS -->
            <a href="<?php echo esc_url(home_url('/proyectos/peis')); ?>" class="group flex min-h-[8rem] flex-col justify-between bg-white p-7 transition-colors duration-300 hover:bg-seu hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-seu sm:p-8">
                <div class="flex items-start justify-between">

                    <!--span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                        north_east
                    </span-->
                </div>

                <div class="mt-12">
                    <span class="block font-sans text-4xl font-light tracking-tight text-seu transition-colors group-hover:text-white">
                        PEIS
                    </span>
                    <h3 class="mt-3 text-base font-medium leading-snug text-ink transition-colors group-hover:text-white">
                        Proyectos de Extensión de Interés Social
                    </h3>
                </div>
            </a>

            <!-- 3. PED -->
            <a href="<?php echo esc_url(home_url('/proyectos/ped')); ?>" class="group flex min-h-[8rem] flex-col justify-between bg-white p-7 transition-colors duration-300 hover:bg-seu hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-seu sm:p-8">
                <div class="flex items-start justify-between">

                    <!--span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                        north_east
                    </span-->
                </div>

                <div class="mt-12">
                    <span class="block font-sans text-4xl font-light tracking-tight text-seu transition-colors group-hover:text-white">
                        PED
                    </span>
                    <h3 class="mt-3 text-base font-medium leading-snug text-ink transition-colors group-hover:text-white">
                        Proyectos de Extensión y Docencia
                    </h3>
                </div>
            </a>

            <!-- 4. Columna derecha apilada (2 bloques) -->
            <div class="grid grid-cols-1 gap-px bg-neutral-200 sm:col-span-2 sm:grid-cols-2 lg:col-span-1 lg:grid-cols-1">

                <!-- Sitios y redes de proyectos -->
                <a href="<?php echo esc_url(home_url('/proyectos/sitios-y-redes')); ?>" class="group flex flex-col justify-between bg-white p-7 transition-colors duration-300 hover:bg-neutral-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-seu">
                    <div class="flex items-start justify-between">
                        <span class="material-symbols-outlined text-[24px] text-seu [font-variation-settings:'wght'_200]" aria-hidden="true">
                            hub
                        </span>
                        <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu [font-variation-settings:'wght'_300]" aria-hidden="true">
                            north_east
                        </span>
                    </div>
                    <div class="mt-6">
                        <span class="block text-[11px] font-medium uppercase  text-neutral-500">
                            Directorio
                        </span>
                        <h3 class="mt-1 text-base font-medium leading-snug text-ink transition-colors group-hover:text-seu">
                            Sitios y redes de proyectos
                        </h3>
                    </div>
                </a>

                <!-- Proyectos Anteriores (Bloque oscuro de archivo) -->
                <a href="<?php echo esc_url(home_url('/proyectos/anteriores')); ?>" class="group flex flex-col justify-between bg-seu p-7 text-white transition-colors duration-300 hover:bg-seu focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-white">
                    <div class="flex items-start justify-between">
                        <span class="material-symbols-outlined text-[24px] text-neutral-300 transition-colors group-hover:text-white [font-variation-settings:'wght'_200]" aria-hidden="true">
                            inventory_2
                        </span>
                        <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                            north_east
                        </span>
                    </div>
                    <div class="mt-6">
                        <span class="block text-[11px] font-medium uppercase  text-neutral-300 transition-colors group-hover:text-white/90">
                            Archivo histórico
                        </span>
                        <h3 class="mt-1 text-base font-medium leading-snug text-white">
                            Proyectos Anteriores
                        </h3>
                    </div>
                </a>

            </div>

        </div>

    </div>
</section>