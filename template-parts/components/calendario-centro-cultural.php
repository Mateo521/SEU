<?php
/**
 * Componente: Calendario dinámico de ocupación — Centro Cultural UNSL
 * Tabla accesible con columna horaria fija y estados de alto contraste.
 */
$sala_activa  = isset($_GET['sala']) ? sanitize_text_field($_GET['sala']) : 'AUDITORIO';
$vista_activa = isset($_GET['vista']) ? sanitize_text_field($_GET['vista']) : 'semana';
$fecha_hoy    = date('Y-m-d', current_time('timestamp'));
$fecha_base   = isset($_GET['fecha']) ? sanitize_text_field($_GET['fecha']) : $fecha_hoy;

$fechas_mostrar = array();
if ($vista_activa === 'dia') {
    $fechas_mostrar[] = $fecha_base;
} else {
    for ($i = 0; $i < 7; $i++) {
        $fechas_mostrar[] = date('Y-m-d', strtotime("+$i days", strtotime($fecha_base)));
    }
}

$meta_query = array(
    'relation' => 'AND',
    array(
        'key'     => 'sala',
        'value'   => $sala_activa,
        'compare' => '=',
    ),
);

if ($vista_activa === 'dia') {
    $meta_query[] = array(
        'key'     => 'fecha_evento',
        'value'   => $fechas_mostrar[0],
        'compare' => '=',
        'type'    => 'DATE',
    );
} else {
    $meta_query[] = array(
        'key'     => 'fecha_evento',
        'value'   => array($fechas_mostrar[0], $fechas_mostrar[6]),
        'compare' => 'BETWEEN',
        'type'    => 'DATE',
    );
}

$query_reservas = new WP_Query(array(
    'post_type'      => 'reserva_cc',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'meta_query'     => $meta_query,
));

$mapa_ocupacion = array();
if ($query_reservas->have_posts()) {
    while ($query_reservas->have_posts()) {
        $query_reservas->the_post();
        $fecha = get_post_meta(get_the_ID(), 'fecha_evento', true);
        $h_ini = intval(substr((string) get_post_meta(get_the_ID(), 'hora_armado', true), 0, 2));
        $h_fin = intval(substr((string) get_post_meta(get_the_ID(), 'hora_fin', true), 0, 2));

        if (!$h_ini) {
            $hora_exacta = (string) get_post_meta(get_the_ID(), 'hora', true);
            $h_ini       = intval(substr($hora_exacta, 0, 2));
            $h_fin       = $h_ini;
        }
        for ($h = $h_ini; $h <= $h_fin; $h++) {
            $hora_str = sprintf('%02d:00', $h);
            $mapa_ocupacion[$fecha][$hora_str] = true;
        }
    }
    wp_reset_postdata();
}

$horas_dia = array('08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00');
?>

<div class="space-y-6">

    <!-- Barra de filtros y leyenda -->
    <div class="flex flex-col justify-between gap-5 rounded-sm border border-neutral-200 border-l-4 border-l-seu bg-paper p-5 lg:flex-row lg:items-end">
        <form id="form-filtros-calendario" method="GET" class="grid flex-1 grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="sala" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#52525b]">Sala</label>
                <select name="sala" id="sala" class="fld">
                    <option value="AUDITORIO" <?php selected($sala_activa, 'AUDITORIO'); ?>>Auditorio Mauricio López</option>
                    <option value="MICROCINE" <?php selected($sala_activa, 'MICROCINE'); ?>>Microcine</option>
                </select>
            </div>

            <div>
                <label for="vista" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#52525b]">Vista</label>
                <select name="vista" id="vista" class="fld">
                    <option value="semana" <?php selected($vista_activa, 'semana'); ?>>Semanal (7 días)</option>
                    <option value="dia" <?php selected($vista_activa, 'dia'); ?>>Diaria</option>
                </select>
            </div>

            <div>
                <label for="fecha" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#52525b]">Fecha inicial</label>
                <input type="date" name="fecha" id="fecha" value="<?php echo esc_attr($fecha_base); ?>" class="fld">
            </div>
        </form>

        <!-- Leyenda visual -->
        <div class="flex flex-wrap items-center gap-4 border-t border-neutral-200 pt-4 text-xs font-bold lg:border-t-0 lg:pt-0">
            <span class="inline-flex items-center gap-2 text-emerald-900">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                <span>Disponible</span>
            </span>
            <span class="inline-flex items-center gap-2 text-seu">
                <span class="h-2.5 w-2.5 rounded-full bg-seu" aria-hidden="true"></span>
                <span>Ocupado</span>
            </span>
            <?php if ($fecha_base !== $fecha_hoy) : ?>
                <a href="<?php echo esc_url(remove_query_arg('fecha')); ?>" class="rounded-sm border border-neutral-300 bg-white px-2.5 py-1 text-ink transition-colors hover:border-seu hover:text-seu">
                    Volver a hoy
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabla responsiva con columna horaria fija -->
    <div class="overflow-x-auto rounded-sm border border-neutral-200 bg-white">
        <table class="w-full border-collapse text-left text-sm whitespace-nowrap">
            <thead>
                <tr class="border-b-2 border-ink bg-paper text-ink">
                    <th scope="col" class="sticky left-0 z-10 w-24 border-r border-neutral-200 bg-paper px-4 py-3.5 text-center text-xs font-bold uppercase tracking-wider text-[#52525b]">
                        Hora
                    </th>
                    <?php foreach ($fechas_mostrar as $fecha) :
                        $es_hoy = ($fecha === $fecha_hoy);
                    ?>
                        <th scope="col" class="border-r border-neutral-200 px-3 py-3.5 text-center last:border-r-0 <?php echo $es_hoy ? 'bg-seu-soft text-seu' : ''; ?>">
                            <span class="block text-[11px] font-bold uppercase tracking-wider <?php echo $es_hoy ? 'text-seu' : 'text-[#57575e]'; ?>">
                                <?php echo esc_html(date_i18n('l', strtotime($fecha))); ?>
                            </span>
                            <span class="mt-0.5 block text-base font-bold tabular-nums <?php echo $es_hoy ? 'text-seu' : 'text-ink'; ?>">
                                <?php echo esc_html(date_i18n('j/n', strtotime($fecha))); ?>
                            </span>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200">
                <?php foreach ($horas_dia as $hora) : ?>
                    <tr class="transition-colors hover:bg-paper/50">
                        <th scope="row" class="sticky left-0 z-10 border-r border-neutral-200 bg-paper px-4 py-3 text-center text-xs font-bold tabular-nums text-ink">
                            <?php echo esc_html($hora); ?>
                        </th>

                        <?php foreach ($fechas_mostrar as $fecha) :
                            $is_ocupado = isset($mapa_ocupacion[$fecha][$hora]);
                        ?>
                            <td class="border-r border-neutral-100 px-2.5 py-2.5 text-center last:border-r-0">
                                <?php if ($is_ocupado) : ?>
                                    <span class="inline-flex items-center gap-1 rounded-sm bg-seu px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                                        Ocupado
                                    </span>
                                <?php else : ?>
                                    <span class="inline-flex items-center gap-1 rounded-sm border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-900">
                                        Libre
                                    </span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('form-filtros-calendario');
        if (!form) return;
        form.querySelectorAll('select, input').forEach(control => {
            control.addEventListener('change', () => form.submit());
        });
    });
</script>
