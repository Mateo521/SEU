<?php
/**
 * Componente: Marco Institucional SEU + CAEX
 * Bloque tipográfico arquitectónico a ancho completo + cinta cromática de 10 columnas de facultades UNSL.
 */

$dependencias_unsl = array(
    array('sigla' => 'UNSL',   'nombre' => 'Universidad Nacional de San Luis', 'color' => '#1F2449'),
    array('sigla' => 'FQByF',  'nombre' => 'Facultad de Química, Bioquímica y Farmacia', 'color' => '#008D3B'),
    array('sigla' => 'FCS',    'nombre' => 'Facultad de Ciencias de la Salud', 'color' => '#A5C614'),
    array('sigla' => 'FaPsi',  'nombre' => 'Facultad de Psicología', 'color' => '#F4B318'),
    array('sigla' => 'FCH',    'nombre' => 'Facultad de Ciencias Humanas', 'color' => '#ED6F03'),
    array('sigla' => 'FCFMyN', 'nombre' => 'Facultad de Ciencias Físico Matemáticas y Naturales', 'color' => '#E42420'),
    array('sigla' => 'IPAU',   'nombre' => 'Instituto Politécnico y Artístico Universitario', 'color' => '#972F70'),
    array('sigla' => 'FCEJS',  'nombre' => 'Facultad de Ciencias Económicas, Jurídicas y Sociales', 'color' => '#502773'),
    array('sigla' => 'FICA',   'nombre' => 'Facultad de Ingeniería y Ciencias Agropecuarias', 'color' => '#4B707F'),
    array('sigla' => 'FTU',    'nombre' => 'Facultad de Turismo y Urbanismo', 'color' => '#996A16'),
);
?>

<section id="institucional" aria-labelledby="institucional-heading" class="dark-surface bg-ink py-16 text-white sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Bloque superior: Declaración institucional (7 cols) + Columna CAEX (5 cols) -->
        <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-14">

            <div class="lg:col-span-7">
                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/logo-seu-blanco.png'); ?>"
                    alt="Escudo Secretaría de Extensión Universitaria - UNSL"
                    class="h-12 w-auto object-contain sm:h-14">

                <h2 id="institucional-heading" class="mt-7 font-sans text-3xl font-bold leading-[1.12] tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.65rem]">
                    La extensión como puente permanente entre la universidad pública y San Luis
                </h2>

                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-neutral-300 sm:text-base">
                    La Secretaría de Extensión Universitaria promueve la interacción crítica y creativa entre la comunidad académica y el territorio, fortaleciendo el derecho a la educación, la cultura y la participación social.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-4">
                    <a
                        href="<?php echo esc_url(home_url('/institucional')); ?>"
                        class="group inline-flex items-center gap-2 rounded bg-white px-5 py-3 text-sm font-bold text-ink transition-colors hover:bg-paper">
                        <span>Organigrama y equipo de gestión</span>
                        <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

           
            <div class=" border-seu pl-6 lg:col-span-5 lg:mt-4">
                
                <h3 class="mt-2 font-sans text-2xl font-bold tracking-tight text-white">
                    CAEX — Comisión Asesora de Extensión Universitaria
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-neutral-300">
                    Espacio federal y democrático integrado por representantes de cada facultad e instituto de la Universidad Nacional de San Luis para diseñar, evaluar y acompañar las políticas extensionistas.
                </p>
                <a
                    href="<?php echo esc_url(home_url('/caex')); ?>"
                    class="group mt-6 inline-flex items-center gap-2 border-b border-white/40 pb-1 text-sm font-bold text-white transition-colors hover:border-white">
                    <span>Conocer integrantes y normativa CAEX</span>
                    <span class="material-symbols-outlined text-[17px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

        </div>

        
        <div class="mt-14 border-t border-white/15 pt-8">
            
            <ul class="grid grid-cols-2 gap-2 sm:grid-cols-5 lg:grid-cols-10" aria-label="Facultades e institutos representados en CAEX">
                <?php foreach ($dependencias_unsl as $dep) : ?>
                    <li
                        class="overflow-hidden rounded bg-white/[0.04] transition-colors hover:bg-white/[0.09]"
                        title="<?php echo esc_attr($dep['nombre']); ?>">
                        <span class="block h-2.5 w-full" style="background-color: <?php echo esc_attr($dep['color']); ?>;" aria-hidden="true"></span>
                        <span class="block px-2.5 py-2.5 text-center text-xs font-bold tracking-wide text-neutral-200">
                            <?php echo esc_html($dep['sigla']); ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</section>
