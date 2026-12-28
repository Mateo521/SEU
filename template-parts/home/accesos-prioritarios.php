<?php

/**
 * Componente: Ejes de la Secretaría (Proyectos · Programas · Estrategias Formativas)
 * Tríptico institucional de alto impacto en la paleta SEU (#8a0c18, #111113 y #ffffff)
 * con emblemas hexagonales vectoriales, contraste WCAG AAA y accesos directos integrados.
 */

$ejes_triptico = array(
    array(
        'num'     => '01',
        'sigla'   => 'E',
        'titulo'  => 'Proyectos',
        'desc'    => 'Proyectos PED, PEII y PEIS que orientan a la promoción del desarrollo regional y a la mejora de la calidad de vida de la población, clasificados en diferentes temáticas.',
        'url'     => home_url('/proyectos'),
        'cta'     => 'Explorar proyectos',
        'tema'    => 'crimson',
        'enlaces' => array(
            array('label' => 'PEII',    'url' => home_url('/proyectos/peii')),
            array('label' => 'PEIS',    'url' => home_url('/proyectos/peis')),
            array('label' => 'PED',     'url' => home_url('/proyectos/ped')),
            array('label' => 'Redes',   'url' => home_url('/proyectos/sitios-y-redes')),
            array('label' => 'Archivo', 'url' => home_url('/proyectos/anteriores')),
        ),
    ),
    array(
        'num'     => '02',
        'sigla'   => 'PROG',
        'titulo'  => 'Programas',
        'desc'    => 'Formulación de políticas universitarias nacionales que lograron y logran una educación superior de excelencia, articulada y comprometida con la justicia social.',
        'url'     => home_url('/programas'),
        'cta'     => 'Ver programas',
        'tema'    => 'ink',
        'enlaces' => array(
            array('label' => 'Programas SEU',  'url' => home_url('/programas')),
            array('label' => 'Convocatorias',  'url' => home_url('/convocatorias')),
            array('label' => 'Premios UNSL',   'url' => home_url('/premios')),
        ),
    ),
    array(
        'num'     => '03',
        'sigla'   => 'EF',
        'titulo'  => 'Estrategias Formativas',
        'desc'    => 'Inscripción y postulación a los cursos y talleres que se brindan a través de la Secretaría de Extensión Universitaria, además de la publicación de resoluciones aprobadas.',
        'url'     => home_url('/capacitaciones'),
        'cta'     => 'Ver oferta formativa',
        'tema'    => 'light',
        'enlaces' => array(
            array('label' => 'Capacitaciones', 'url' => home_url('/capacitaciones')),
            array('label' => 'Diplomaturas',   'url' => home_url('/diplomaturas')),
            array('label' => 'Becas',          'url' => home_url('/becas-y-pasantias')),
        ),
    ),
);
?>

<section id="extension-formacion" aria-labelledby="extension-heading" class="border-t border-neutral-200 bg-paper py-16 text-ink sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-10 flex flex-col justify-between gap-4 border-b-2 border-ink pb-5 sm:flex-row sm:items-end">
            <div>

                <h2 id="extension-heading" class="mt-2 font-sans text-3xl font-bold tracking-[-0.02em] text-ink sm:text-4xl">
                    Extensión y formación
                </h2>
            </div>

            <a
                href="<?php echo esc_url(home_url('/convocatorias')); ?>"
                class="group inline-flex w-fit items-center gap-2 text-sm font-bold text-ink transition-colors hover:text-seu">
                <span class="border-b border-ink pb-0.5 transition-colors group-hover:border-seu">Ver convocatorias vigentes</span>
                <span class="material-symbols-outlined text-[17px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <?php foreach ($ejes_triptico as $eje) :
                $es_oscuro = ($eje['tema'] !== 'light');

                if ($eje['tema'] === 'crimson') {
                    $card_classes   = 'dark-surface bg-seu text-white border border-seu-dark shadow-sm';
                    $num_classes    = 'text-white/60';
                    $divider_class  = 'border-white/20';
                    $desc_classes   = 'text-white/90';
                    $pill_classes   = 'border-white/30 bg-white/10 text-white hover:border-white hover:bg-white hover:text-seu';
                    $cta_classes    = 'text-white hover:text-neutral-200';
                    $hex_stroke     = '#ffffff';
                    $hex_text       = '#ffffff';
                } elseif ($eje['tema'] === 'ink') {
                    $card_classes   = 'dark-surface bg-ink text-white border border-ink  shadow-sm';
                    $num_classes    = 'text-neutral-400';
                    $divider_class  = 'border-white/15';
                    $desc_classes   = 'text-neutral-200';
                    $pill_classes   = 'border-white/25 bg-white/5 text-white hover:border-seu hover:bg-seu hover:text-white';
                    $cta_classes    = 'text-white hover:text-neutral-200';
                    $hex_stroke     = '#ffffff';
                    $hex_text       = '#ffffff';
                } else {
                    $card_classes   = 'bg-white text-ink border border-neutral-300  shadow-sm';
                    $num_classes    = 'text-[#57575e]';
                    $divider_class  = 'border-neutral-200';
                    $desc_classes   = 'text-[#404045]';
                    $pill_classes   = 'border-neutral-300 bg-paper text-ink hover:border-seu hover:bg-seu hover:text-white';
                    $cta_classes    = 'text-seu hover:text-seu-dark';
                    $hex_stroke     = '#8a0c18';
                    $hex_text       = '#8a0c18';
                }

                $sigla_font_size = strlen($eje['sigla']) > 2 ? '11.5' : (strlen($eje['sigla']) === 2 ? '16' : '21');
            ?>
                <article class="flex flex-col justify-between rounded-sm p-7   sm:p-8 <?php echo esc_attr($card_classes); ?>">

                    <div>

                        <div class="flex items-start justify-between gap-4">
                            <svg class="size-16 shrink-0" viewBox="0 0 64 64" fill="none" aria-hidden="true">

                                <polygon
                                    points="32,3 57,17.5 57,46.5 32,61 7,46.5 7,17.5"
                                    stroke="<?php echo esc_attr($hex_stroke); ?>"
                                    stroke-width="2.2"
                                    stroke-linejoin="round" />

                                <polygon
                                    points="32,9 51.5,20.2 51.5,43.8 32,55 12.5,43.8 12.5,20.2"
                                    stroke="<?php echo esc_attr($hex_stroke); ?>"
                                    stroke-opacity="0.35"
                                    stroke-width="1.2"
                                    stroke-linejoin="round" />

                                <text
                                    x="32"
                                    y="32"
                                    text-anchor="middle"
                                    dominant-baseline="central"
                                    fill="<?php echo esc_attr($hex_text); ?>"
                                    font-family="'PT Sans', sans-serif"
                                    font-weight="700"
                                    font-size="<?php echo esc_attr($sigla_font_size); ?>"
                                    letter-spacing="0.04em"><?php echo esc_html($eje['sigla']); ?></text>

                                <path
                                    d="M20 44.5 C24 42.5, 29 42.5, 32 45 C35 42.5, 40 42.5, 44 44.5"
                                    stroke="<?php echo esc_attr($hex_stroke); ?>"
                                    stroke-width="1.8"
                                    stroke-linecap="round" />
                            </svg>


                        </div>


                        <h3 class="mt-6 font-sans text-2xl font-bold uppercase tracking-[0.02em] sm:text-[1.65rem]">
                            <a href="<?php echo esc_url($eje['url']); ?>" class="underline-offset-4 hover:underline">
                                <?php echo esc_html($eje['titulo']); ?>
                            </a>
                        </h3>


                        <div class="mt-4  pt-4 <?php echo esc_attr($divider_class); ?>">
                            <p class="text-sm leading-relaxed sm:text-[15px] <?php echo esc_attr($desc_classes); ?>">
                                <?php echo esc_html($eje['desc']); ?>
                            </p>
                        </div>


                        <ul class="mt-5 flex flex-wrap gap-1.5" aria-label="Accesos directos de <?php echo esc_attr($eje['titulo']); ?>">
                            <?php foreach ($eje['enlaces'] as $link) : ?>
                                <li>
                                    <a
                                        href="<?php echo esc_url($link['url']); ?>"
                                        class="inline-block rounded-sm border px-2.5 py-1 text-xs font-bold transition-colors <?php echo esc_attr($pill_classes); ?>">
                                        <?php echo esc_html($link['label']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>


                    <div class="mt-8 border-t pt-5 <?php echo esc_attr($divider_class); ?>">
                        <a
                            href="<?php echo esc_url($eje['url']); ?>"
                            class="group inline-flex w-full items-center justify-between text-sm font-bold transition-colors <?php echo esc_attr($cta_classes); ?>">
                            <span><?php echo esc_html($eje['cta']); ?></span>
                            <span class="material-symbols-outlined text-[19px]  " aria-hidden="true">
                                arrow_forward
                            </span>
                        </a>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>


        <div class="mt-6 flex flex-col justify-between gap-4 rounded-sm border border-neutral-300 bg-white px-6 py-5 sm:flex-row sm:items-center sm:px-8">
            <div class="flex items-start gap-3.5 sm:items-center">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-sm bg-seu-soft text-seu" aria-hidden="true">
                    <span class="material-symbols-outlined text-[21px]">campaign</span>
                </span>
                <div>
                    <p class="text-sm font-bold text-ink sm:text-base">
                        Convocatorias abiertas de extensión universitaria
                    </p>
                    <p class="text-xs text-[#52525b] sm:text-sm">
                        Bases, reglamentos y fechas de presentación para proyectos PEIS, PEII y PED.
                    </p>
                </div>
            </div>

            <a
                href="<?php echo esc_url(home_url('/convocatorias')); ?>"
                class="group inline-flex w-fit shrink-0 items-center gap-2 rounded-sm bg-ink px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-seu">
                <span>Bases y postulación</span>
                <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

    </div>
</section>