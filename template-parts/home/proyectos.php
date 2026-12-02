<?php

/**
 * Componente: Extensión universitaria y convocatorias (Estilo Editorial)
 */
?>
<section id="proyectos" class="border-t border-neutral-200 bg-white py-6 text-ink">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-10 flex flex-col justify-between gap-4 border-b border-neutral-300 pb-6 sm:flex-row sm:items-end">
            <div>
                <h2 class="mt-2 font-sans text-3xl font-light tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Extensión universitaria
                </h2>
            </div>
            <a href="<?php echo esc_url(home_url('/proyectos')); ?>" class="group inline-flex items-center gap-1.5 border-b border-neutral-900 pb-0.5 text-sm font-medium text-ink transition hover:border-seu hover:text-seu">
                <span>Explorar archivo</span>
                <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-px border border-neutral-200 bg-neutral-200 lg:grid-cols-12">

            <!-- IZQUIERDA (7 cols): Proyectos + Modalidades -->
            <div class="flex flex-col justify-between bg-white p-8 sm:p-10 lg:col-span-7">
                <div>
                    <div class="mb-4 flex items-center justify-between text-xs font-medium uppercase tracking-[0.2em]">
                        <span class="text-seu">Modalidades</span>
                        <span class="tabular-nums text-neutral-400">01</span>
                    </div>
                    <h3 class="font-sans text-2xl font-light tracking-tight text-ink sm:text-3xl">
                        Proyectos de Extensión
                    </h3>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-neutral-600">
                        Proyectos PEIS, PEII y PED. Explorá los proyectos anteriores, las categorías y las convocatorias vigentes.
                    </p>

                    <ul class="mt-8 divide-y divide-neutral-200 border-y border-neutral-200" aria-label="Categorías de proyectos">
                        <li>
                            <a href="#" class="group flex items-center justify-between gap-4 py-4 text-sm font-medium text-ink transition hover:text-seu">
                                <span>Interés Institucional (PEII)</span>
                                <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu [font-variation-settings:'wght'_300]">north_east</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="group flex items-center justify-between gap-4 py-4 text-sm font-medium text-ink transition hover:text-seu">
                                <span>Interés Social (PEIS)</span>
                                <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu [font-variation-settings:'wght'_300]">north_east</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="group flex items-center justify-between gap-4 py-4 text-sm font-medium text-ink transition hover:text-seu">
                                <span>Extensión y Docencia (PED)</span>
                                <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu [font-variation-settings:'wght'_300]">north_east</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="group flex items-center justify-between gap-4 py-4 text-sm font-medium text-ink transition hover:text-seu">
                                <span>Proyectos anteriores</span>
                                <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-seu [font-variation-settings:'wght'_300]">north_east</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Sub-bloque Programas al pie para equilibrar columnas -->
                <div class="mt-8 flex flex-col justify-between gap-4 bg-neutral-50 p-6 sm:flex-row sm:items-center border border-neutral-200">
                    <div>
                        <h4 class="font-sans text-lg font-medium text-ink">Programas</h4>
                        <p class="mt-1 text-sm text-neutral-600">
                            Políticas universitarias y fortalecimiento de las trayectorias estudiantiles.
                        </p>
                    </div>
                    <a href="#" class="group inline-flex shrink-0 items-center gap-1.5 border-b border-neutral-900 pb-0.5 text-sm font-medium text-ink transition hover:border-seu hover:text-seu">
                        <span>Ver programas</span>
                        <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                    </a>
                </div>
            </div>

            <!-- DERECHA (5 cols): Convocatorias 2027 + Rendición de subsidios -->
            <div class="flex flex-col gap-px bg-neutral-200 lg:col-span-5">

                <!-- Convocatorias 2027 en color SEU -->
                <div class="flex flex-1 flex-col justify-between bg-seu p-8 text-white sm:p-10">
                    <div>
                        <span class="inline-block border border-white/30 bg-white/10 px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.2em] text-white">
                            Inscripción abierta
                        </span>
                        <h3 class="mt-5 font-sans text-3xl font-light tracking-tight text-white">
                            Convocatorias 2027
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-white/85">
                            Abierta la inscripción para Proyectos de Extensión de Interés Social (PEIS) y Proyectos de Extensión de Interés Institucional (PEII).
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#" class="group inline-flex items-center gap-2 bg-white px-5 py-3 text-sm font-medium text-ink transition hover:bg-neutral-100">
                            <span>Inscribirse</span>
                            <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                        </a>
                        <a href="#" class="inline-flex items-center border border-white/50 px-5 py-3 text-sm font-medium text-white transition hover:border-white hover:bg-white/10">
                            Bases y condiciones
                        </a>
                    </div>
                </div>

                <!-- Rendición de subsidios -->
                <div class="flex flex-col justify-between bg-white p-8 sm:p-10">
                    <div>
                        <div class="mb-3 flex items-center justify-between text-xs font-medium uppercase tracking-[0.2em]">
                            <span class="text-neutral-500">Gestión administrativa</span>
                            <span class="material-symbols-outlined text-[20px] text-neutral-400 [font-variation-settings:'wght'_200]">receipt_long</span>
                        </div>
                        <h3 class="font-sans text-2xl font-light tracking-tight text-ink">
                            Rendición de subsidios
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-neutral-600">
                            Encontrá información y documentación para realizar la rendición de los subsidios otorgados a proyectos de extensión.
                        </p>
                    </div>

                    <a href="#" class="group mt-6 inline-flex w-fit items-center gap-1.5 border-b border-neutral-900 pb-0.5 text-sm font-medium text-ink transition hover:border-seu hover:text-seu">
                        <span>Ver información</span>
                        <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>