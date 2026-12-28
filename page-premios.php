<?php

/**
 * Template Name: Premios Institucionales
 * Diseño editorial minimalista y accesible para los premios Polo Godoy Rojo y Mauricio Amílcar López.
 */
get_header();

$polo_bases_url       = function_exists('get_field') ? get_field('polo_bases_url') : '';
$polo_tabla           = function_exists('get_field') ? get_field('polo_tabla_historico') : '';
$lopez_resolucion_url = function_exists('get_field') ? get_field('lopez_resolucion_url') : '';
$lopez_tabla          = function_exists('get_field') ? get_field('lopez_tabla_historico') : '';

$disciplinas_polo = array('Letras', 'Danzas', 'Fotografía', 'Escultura', 'Música', 'Teatro', 'Pintura');

$tabla_classes = 'overflow-x-auto
    [&_table]:w-full [&_table]:border-collapse [&_table]:text-left [&_table]:text-sm
    [&_thead]:border-b-2 [&_thead]:border-ink [&_thead]:bg-paper [&_thead]:text-ink
    [&_th]:px-4 [&_th]:py-3.5 [&_th]:text-xs [&_th]:font-bold [&_th]:uppercase [&_th]:tracking-wider [&_th]:text-[#404045]
    [&_td]:border-b [&_td]:border-neutral-200 [&_td]:px-4 [&_td]:py-3.5 [&_td]:text-[#2a2a2e] [&_td]:align-top
    [&_td:first-child]:font-bold [&_td:first-child]:tabular-nums [&_td:first-child]:text-ink
    [&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-paper/70';
?>

<main id="contenido" class="bg-white text-ink">

    <header class="dark-surface bg-ink text-white">
        <div class="mx-auto max-w-7xl px-4 pt-12 pb-10 sm:px-6 sm:pt-16 sm:pb-12 lg:px-8">
            <div class="max-w-3xl">

                <h1 class="mt-3 font-sans text-3xl font-bold leading-[1.08] tracking-[-0.02em] text-white sm:text-5xl">
                    Premios Institucionales
                </h1>
                <p class="mt-4 text-base leading-relaxed text-neutral-300 sm:text-lg">
                    Distinciones otorgadas por la Universidad Nacional de San Luis a la trayectoria cultural, artística y a la defensa de los Derechos Humanos.
                </p>
            </div>
        </div>

        <nav aria-label="Premios institucionales" class="border-t border-white/15 bg-black/25">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2">
                    <a
                        href="#polo-godoy-rojo"
                        class="group flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4 transition-colors hover:bg-white/5 sm:border-b-0 sm:border-r sm:border-white/10 sm:first:border-l">
                        <div>
                            <span class="mt-0.5 block font-sans text-base font-bold text-white">Premio Polo Godoy Rojo</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-y-0.5 group-hover:text-white" aria-hidden="true">south</span>
                    </a>

                    <a
                        href="#mauricio-amilcar-lopez"
                        class="group flex items-center justify-between gap-4 border-white/10 px-5 py-4 transition-colors hover:bg-white/5 sm:border-r">
                        <div>
                            <span class="mt-0.5 block font-sans text-base font-bold text-white">Premio Rector Mauricio Amílcar López</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-neutral-400 transition-transform group-hover:translate-y-0.5 group-hover:text-white" aria-hidden="true">south</span>
                    </a>
                </div>
            </div>
        </nav>
    </header>


    <section id="polo-godoy-rojo" aria-labelledby="polo-heading" class="scroll-mt-24 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">


                    <h2 id="polo-heading" class="mt-3 font-sans text-3xl font-bold tracking-[-0.02em] text-ink sm:text-4xl">
                        Premio Polo Godoy Rojo
                    </h2>

                    <div class="mt-5 max-w-2xl space-y-4 text-base leading-relaxed text-[#404045]">
                        <p>
                            Este premio se ha consolidado a lo largo de sus ediciones, destacándose por su contribución a distinguir la tarea de los artistas en San Luis, en variados rubros y categorías.
                        </p>
                        <p>
                            La primera edición estuvo destinada a reconocer el aporte en Letras, inspirada en la memoria del gran escritor puntano. Luego se entregó en reconocimiento a las Danzas, Fotografía, Escultura, Música, Teatro y Pintura.
                        </p>
                    </div>


                    <ul class="mt-6 flex flex-wrap gap-2" aria-label="Disciplinas distinguidas">
                        <?php foreach ($disciplinas_polo as $disc) : ?>
                            <li class="rounded-sm border border-neutral-200 bg-paper px-3 py-1 text-xs font-bold text-[#404045]">
                                <?php echo esc_html($disc); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>


                <div class="rounded-sm border border-neutral-200  bg-paper p-6 sm:p-7 lg:col-span-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-seu">Documentación</p>
                    <h3 class="mt-1.5 font-sans text-xl font-bold text-ink">
                        Bases y propuestas
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#404045]">
                        Consultá el reglamento, criterios de evaluación y requisitos para la presentación de candidaturas al Premio Polo Godoy Rojo.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <?php if ($polo_bases_url) : ?>
                            <a
                                href="<?php echo esc_url($polo_bases_url); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-sm bg-seu px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-seu-dark">
                                <span>Bases para propuestas</span>
                                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">open_in_new</span>
                            </a>
                        <?php else : ?>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#57575e]">
                                Próximamente bases actualizadas
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>


            <div class="premio-historico-wrap mt-12 border-t-2 border-ink pt-8">
                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <h3 class="font-sans text-xl font-bold tracking-tight text-ink sm:text-2xl">
                            Histórico de premiados
                        </h3>
                        <p class="mt-1 text-xs text-[#52525b]">
                            Registro cronológico de artistas y referentes distinguidos.
                        </p>
                    </div>

                    <?php if ($polo_tabla) : ?>
                        <div class="premio-filter-box hidden w-full sm:w-72">
                            <label for="filtro-polo" class="sr-only">Filtrar histórico Premio Polo Godoy Rojo</label>
                            <input
                                id="filtro-polo"
                                type="search"
                                placeholder="Filtrar por año, nombre o rubro..."
                                class="premio-table-filter fld">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rounded-sm border border-neutral-200 bg-white">
                    <div class="premio-table-container <?php echo esc_attr($tabla_classes); ?>">
                        <?php if ($polo_tabla) : ?>
                            <?php echo $polo_tabla; ?>
                        <?php else : ?>
                            <p class="p-6 text-sm text-[#52525b]">La tabla de ganadores se actualizará próximamente.</p>
                        <?php endif; ?>
                    </div>
                    <p class="premio-empty-msg hidden p-6 text-sm text-[#52525b]">
                        No se encontraron registros que coincidan con el filtro ingresado.
                    </p>
                </div>
            </div>

        </div>
    </section>


    <section id="mauricio-amilcar-lopez" aria-labelledby="lopez-heading" class="scroll-mt-24 border-t border-neutral-200 bg-paper py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">


                    <h2 id="lopez-heading" class="mt-3 font-sans text-3xl font-bold tracking-[-0.02em] text-ink sm:text-4xl">
                        Premio Rector Mauricio Amílcar López
                    </h2>

                    <div class="mt-5 max-w-2xl space-y-4 text-base leading-relaxed text-[#404045]">
                        <p>
                            Otorgado anualmente a la persona o institución que se haya destacado en la defensa y promoción de los Derechos Humanos.
                        </p>
                        <p>
                            El premio lleva el nombre del primer Rector de la UNSL, filósofo, profesor y persona ejemplar víctima de la dictadura militar, secuestrado y desaparecido el 1 de enero de 1977. La Universidad asume esta tarea en fidelidad a su memoria y labor.
                        </p>
                    </div>
                </div>


                <div class="dark-surface rounded-sm  border-seu bg-ink p-6 text-white sm:p-7 lg:col-span-5">
                    
                    <p class="mt-2 font-sans text-lg font-bold leading-snug text-white">
                        Mauricio Amílcar López (1919–1977)
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-300">
                        Primer Rector de la Universidad Nacional de San Luis. Referente ético y académico en la defensa de la educación pública y los Derechos Humanos.
                    </p>

                    <?php if ($lopez_resolucion_url) : ?>
                        <div class="mt-6 border-t border-white/15 pt-5">
                            <a
                                href="<?php echo esc_url($lopez_resolucion_url); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-sm bg-seu px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-seu-light">
                                <span>Ver resolución oficial</span>
                                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">open_in_new</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>


            <div class="premio-historico-wrap mt-12 border-t-2 border-ink pt-8">
                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <h3 class="font-sans text-xl font-bold tracking-tight text-ink sm:text-2xl">
                            Histórico de premiados
                        </h3>
                        <p class="mt-1 text-xs text-[#52525b]">
                            Personas e instituciones reconocidas en la defensa de los Derechos Humanos.
                        </p>
                    </div>

                    <?php if ($lopez_tabla) : ?>
                        <div class="premio-filter-box hidden w-full sm:w-72">
                            <label for="filtro-lopez" class="sr-only">Filtrar histórico Premio Mauricio Amílcar López</label>
                            <input
                                id="filtro-lopez"
                                type="search"
                                placeholder="Filtrar por año o galardonado..."
                                class="premio-table-filter fld">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="rounded-sm border border-neutral-200 bg-white">
                    <div class="premio-table-container <?php echo esc_attr($tabla_classes); ?>">
                        <?php if ($lopez_tabla) : ?>
                            <?php echo $lopez_tabla; ?>
                        <?php else : ?>
                            <p class="p-6 text-sm text-[#52525b]">La tabla de ganadores se actualizará próximamente.</p>
                        <?php endif; ?>
                    </div>
                    <p class="premio-empty-msg hidden p-6 text-sm text-[#52525b]">
                        No se encontraron registros que coincidan con el filtro ingresado.
                    </p>
                </div>
            </div>

        </div>
    </section>


    <section class="border-t border-neutral-200 bg-white py-12">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 px-4 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <div>
                <h2 class="font-sans text-lg font-bold text-ink">¿Consultas sobre postulaciones o normativa?</h2>
                <p class="mt-0.5 text-sm text-[#52525b]">Comunicate con la Secretaría de Extensión Universitaria de la UNSL.</p>
            </div>
            <a
                href="<?php echo esc_url(home_url('/contacto')); ?>"
                class="inline-flex w-fit items-center gap-2 rounded-sm border border-ink bg-white px-5 py-2.5 text-sm font-bold text-ink transition-colors hover:bg-ink hover:text-white">
                <span>Contactar a la SEU</span>
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.premio-historico-wrap').forEach((wrap) => {
            const table = wrap.querySelector('.premio-table-container table');
            const filterBox = wrap.querySelector('.premio-filter-box');
            const input = wrap.querySelector('.premio-table-filter');
            const emptyMsg = wrap.querySelector('.premio-empty-msg');

            if (!table || !filterBox || !input) return;

            const tbody = table.querySelector('tbody');
            const rows = tbody ? Array.from(tbody.querySelectorAll('tr')) : Array.from(table.querySelectorAll('tr')).slice(1);

            if (rows.length <= 1) return;


            filterBox.classList.remove('hidden');

            input.addEventListener('input', function() {
                const query = this.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach((row) => {
                    const match = query === '' || row.textContent.toLowerCase().includes(query);
                    row.hidden = !match;
                    if (match) visible++;
                });

                if (emptyMsg) {
                    emptyMsg.classList.toggle('hidden', visible > 0);
                }
            });
        });
    });
</script>

<?php get_footer(); ?>