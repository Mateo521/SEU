<?php

/**
 * Componente: Accesos prioritarios
 */
?>

<section id="accesos-prioritarios" class="border-t border-neutral-200 bg-white py-16 text-ink sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-10 flex flex-col justify-between gap-4 border-b border-neutral-300 pb-6 sm:flex-row sm:items-end">
            <div>
                <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Extensión y formación
                </h2>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-neutral-500 sm:text-right">
                Vinculación territorial, políticas universitarias y trayectos de formación abiertos a la comunidad.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-px border border-neutral-200 bg-neutral-200 lg:grid-cols-3">

            <a href="<?php echo esc_url(home_url('/proyectos')); ?>" class="group flex flex-col justify-between bg-white p-8 transition-colors duration-300 hover:bg-seu hover:text-white sm:p-10">
                <div>


                    <h3 class="font-sans text-2xl font-light uppercase tracking-wide text-ink transition-colors group-hover:text-white">
                        Proyectos
                    </h3>
                    <p class="mt-4 text-sm leading-relaxed text-neutral-600 transition-colors group-hover:text-white/85">
                        Proyectos PED, PEII y PEIS que orientan a la promoción del desarrollo regional y a la mejora de la calidad de vida de la población, clasificados en diferentes temáticas.
                    </p>
                </div>

                <div class="mt-10 flex items-center justify-between border-t border-neutral-200 pt-5 text-sm font-medium transition-colors group-hover:border-white/20">
                    <span>Explorar proyectos</span>
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                        north_east
                    </span>
                </div>
            </a>

            <a href="<?php echo esc_url(home_url('/programas')); ?>" class="group flex flex-col justify-between bg-white p-8 transition-colors duration-300 hover:bg-seu hover:text-white sm:p-10">
                <div>


                    <h3 class="font-sans text-2xl font-light uppercase tracking-wide text-ink transition-colors group-hover:text-white">
                        Programas
                    </h3>
                    <p class="mt-4 text-sm leading-relaxed text-neutral-600 transition-colors group-hover:text-white/85">
                        Formulación de políticas universitarias nacionales que lograron y logran una educación superior de excelencia, articulada y comprometida con la justicia social.
                    </p>
                </div>

                <div class="mt-10 flex items-center justify-between border-t border-neutral-200 pt-5 text-sm font-medium transition-colors group-hover:border-white/20">
                    <span>Ver programas</span>
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                        north_east
                    </span>
                </div>
            </a>

            <a href="<?php echo esc_url(home_url('/capacitaciones')); ?>" class="group flex flex-col justify-between bg-white p-8 transition-colors duration-300 hover:bg-seu hover:text-white sm:p-10">
                <div>


                    <h3 class="font-sans text-2xl font-light uppercase tracking-wide text-ink transition-colors group-hover:text-white">
                        Estrategias Formativas
                    </h3>
                    <p class="mt-4 text-sm leading-relaxed text-neutral-600 transition-colors group-hover:text-white/85">
                        Inscripción y postulación a los cursos y talleres que se brindan a través de la Secretaría de Extensión Universitaria, además de la publicación de resoluciones aprobadas.
                    </p>
                </div>

                <div class="mt-10 flex items-center justify-between border-t border-neutral-200 pt-5 text-sm font-medium transition-colors group-hover:border-white/20">
                    <span>Ver cursos y diplomaturas</span>
                    <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white [font-variation-settings:'wght'_300]" aria-hidden="true">
                        north_east
                    </span>
                </div>
            </a>

        </div>

    </div>
</section>