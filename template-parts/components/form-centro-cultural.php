<?php
/**
 * Componente: Formulario de solicitud de reserva — Centro Cultural UNSL
 * Diseño editorial en 3 bloques numerados con accesibilidad completa (for/id) y confirmación de envío.
 */

$requerimientos = array(
    '1 mic atril'           => '1 micrófono en el atril',
    '1 mic mesa'            => '1 micrófono en la mesa',
    'Proyección imágenes'   => 'Proyección de imágenes',
    'Proyección videos'     => 'Proyección de videos',
    'Reunión híbrida'       => 'Reunión híbrida (Zoom / Meet)',
    '1 Mic preguntas'       => '1 micrófono para preguntas',
    'Espectáculo artístico' => 'Espectáculo artístico (coordinar con técnica)',
);
?>

<?php if (isset($_GET['reserva']) && $_GET['reserva'] === 'enviada') : ?>
    <div class="mb-10 rounded-sm border border-emerald-300 border-l-4 border-l-emerald-700 bg-emerald-50 p-6 text-emerald-950" role="status">
        <div class="flex items-start gap-3.5">
            <span class="material-symbols-outlined mt-0.5 text-[24px] text-emerald-700" aria-hidden="true">check_circle</span>
            <div>
                <h2 class="font-sans text-xl font-bold">Solicitud de reserva enviada</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-emerald-900">
                    Recibimos tu solicitud correctamente. La confirmación de disponibilidad se comunicará por correo electrónico dentro de las 75 horas hábiles.
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>

<form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST" class="space-y-12">
    <input type="hidden" name="action" value="procesar_reserva_cc">
    <?php wp_nonce_field('reserva_cc_nonce', 'reserva_nonce'); ?>

    <!-- Paso 01: Datos del solicitante -->
    <fieldset class="grid grid-cols-1 gap-8 border-t-2 border-ink pt-8 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-seu">Paso 01</span>
            <legend class="mt-1 font-sans text-2xl font-bold tracking-tight text-ink">
                Datos del solicitante
            </legend>
            <p class="mt-2 text-sm leading-relaxed text-[#52525b]">
                Información de contacto de la persona responsable de la solicitud y sala elegida.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-8">
            <div>
                <label for="cc-nombre" class="lbl">Nombre y Apellido <span class="text-seu">*</span></label>
                <input id="cc-nombre" type="text" name="nombre" autocomplete="name" class="fld" required>
            </div>
            <div>
                <label for="cc-correo" class="lbl">Correo electrónico <span class="text-seu">*</span></label>
                <input id="cc-correo" type="email" name="correo" autocomplete="email" class="fld" required>
            </div>
            <div class="sm:col-span-2">
                <label for="cc-domicilio" class="lbl">Domicilio físico <span class="text-seu">*</span></label>
                <input id="cc-domicilio" type="text" name="domicilio" autocomplete="street-address" class="fld" required>
            </div>
            <div>
                <label for="cc-dni" class="lbl">DNI <span class="text-seu">*</span></label>
                <input id="cc-dni" type="text" name="dni" inputmode="numeric" class="fld" required>
            </div>
            <div>
                <label for="cc-telefono" class="lbl">Teléfono <span class="text-seu">*</span></label>
                <input id="cc-telefono" type="tel" name="telefono" autocomplete="tel" class="fld" required>
            </div>
            <div>
                <label for="cc-profesion" class="lbl">Profesión / Rol <span class="text-seu">*</span></label>
                <input id="cc-profesion" type="text" name="profesion" class="fld" required>
            </div>
            <div>
                <label for="cc-sala" class="lbl">Sala que solicita <span class="text-seu">*</span></label>
                <select id="cc-sala" name="sala" class="fld" required>
                    <option value="" disabled selected>Seleccione una sala</option>
                    <option value="Auditorio">Auditorio Mauricio López</option>
                    <option value="Microcine">Microcine</option>
                </select>
            </div>
        </div>
    </fieldset>

    <!-- Paso 02: Detalles de la actividad -->
    <fieldset class="grid grid-cols-1 gap-8 border-t border-neutral-300 pt-8 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-seu">Paso 02</span>
            <legend class="mt-1 font-sans text-2xl font-bold tracking-tight text-ink">
                Detalles de la actividad
            </legend>
            <p class="mt-2 text-sm leading-relaxed text-[#52525b]">
                Indicá fecha, franja horaria completa (armado, inicio y cierre), institución organizadora y avales.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:col-span-8">
            <div class="sm:col-span-3">
                <label for="cc-actividad" class="lbl">Actividad a desarrollar <span class="text-seu">*</span></label>
                <p id="cc-actividad-ayuda" class="mb-2 text-xs text-[#52525b]">Detallá espectáculo, nombre de elenco o características del encuentro.</p>
                <textarea id="cc-actividad" name="actividad_detalle" aria-describedby="cc-actividad-ayuda" class="fld" rows="3" required></textarea>
            </div>

            <div>
                <label for="cc-fecha" class="lbl">Fecha del evento <span class="text-seu">*</span></label>
                <input id="cc-fecha" type="date" name="fecha_evento" class="fld" required>
            </div>
            <div>
                <label for="cc-armado" class="lbl">Hora de armado <span class="text-seu">*</span></label>
                <input id="cc-armado" type="time" name="hora_armado" class="fld" required>
            </div>
            <div>
                <label for="cc-espectaculo" class="lbl">Hora del espectáculo <span class="text-seu">*</span></label>
                <input id="cc-espectaculo" type="time" name="hora_espectaculo" class="fld" required>
            </div>

            <div>
                <label for="cc-fin" class="lbl">Hora de finalización <span class="text-seu">*</span></label>
                <input id="cc-fin" type="time" name="hora_fin" class="fld" required>
            </div>
            <div class="sm:col-span-2">
                <label for="cc-entidad" class="lbl">Entidad o grupo que representa <span class="text-seu">*</span></label>
                <input id="cc-entidad" type="text" name="entidad" class="fld" required>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:col-span-3 sm:grid-cols-2">
                <div>
                    <label for="cc-aval-unsl" class="lbl">Actividad de la UNSL (Autoridad que avala)</label>
                    <input id="cc-aval-unsl" type="text" name="aval_unsl" class="fld">
                </div>
                <div>
                    <label for="cc-aval-ajeno" class="lbl">Actividad ajena a la UNSL (Explicitar)</label>
                    <input id="cc-aval-ajeno" type="text" name="aval_ajeno" class="fld">
                </div>
            </div>
        </div>
    </fieldset>

    <!-- Paso 03: Requerimientos técnicos -->
    <fieldset class="grid grid-cols-1 gap-8 border-t border-neutral-300 pt-8 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-seu">Paso 03</span>
            <legend class="mt-1 font-sans text-2xl font-bold tracking-tight text-ink">
                Requerimientos técnicos
            </legend>
            <p class="mt-2 text-sm leading-relaxed text-[#52525b]">
                Seleccioná el equipamiento necesario para coordinar previamente con el personal técnico de sala.
            </p>
        </div>

        <div class="space-y-5 lg:col-span-8">
            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <?php foreach ($requerimientos as $val => $etiqueta) : ?>
                    <label class="flex cursor-pointer items-center gap-3 rounded-sm border border-neutral-300 bg-white px-4 py-3 text-sm font-bold text-ink transition-colors has-[:checked]:border-seu has-[:checked]:bg-seu-soft has-[:checked]:text-seu hover:border-neutral-400">
                        <input type="checkbox" name="req_tecnicos[]" value="<?php echo esc_attr($val); ?>" class="accent-[#8a0c18]">
                        <span><?php echo esc_html($etiqueta); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div>
                <label for="cc-req-otro" class="lbl">Otro requerimiento técnico <span class="font-normal text-[#57575e]">(opcional)</span></label>
                <input id="cc-req-otro" type="text" name="req_otro" placeholder="Especificar equipamiento adicional..." class="fld">
            </div>
        </div>
    </fieldset>

    <!-- Notas importantes y botón de envío -->
    <div class="grid grid-cols-1 gap-8 border-t border-neutral-300 pt-8 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#52525b]">Condiciones</span>
            <h3 class="mt-1 font-sans text-xl font-bold text-ink">Notas importantes</h3>
        </div>

        <div class="space-y-6 lg:col-span-8">
            <div class="rounded-sm border border-neutral-200 border-l-4 border-l-seu bg-paper p-6 text-sm text-[#404045]">
                <ul class="list-disc space-y-2.5 pl-5 leading-relaxed">
                    <li>La <strong class="text-ink">confirmación</strong> de la reserva se comunica por correo electrónico dentro de las 75 horas hábiles.</li>
                    <li>El <strong class="text-ink">arancel</strong> de sala se actualiza 30 días antes de la fecha solicitada. Solicitar instructivo de pago a <a href="mailto:seu.unsl@gmail.com" class="font-bold text-seu hover:underline">seu.unsl@gmail.com</a>.</li>
                    <li>Tras confirmarse, comunicarse con el equipo técnico al <strong class="text-ink">+54 (0266) 4520300 interno 5560</strong>.</li>
                    <li>El contrato correspondiente debe firmarse con <strong class="text-ink">20 días de anticipación</strong>.</li>
                    <li>En caso de <strong class="text-ink">suspensión</strong>, informar a la brevedad a la SEU (<strong class="text-ink">interno 5321</strong>).</li>
                </ul>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-sm bg-seu px-8 py-4 text-sm font-bold text-white transition-colors hover:bg-seu-dark sm:w-auto">
                    <span>Enviar solicitud de reserva</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                </button>
                <p class="text-xs text-[#52525b]">
                    Los campos con <span class="font-bold text-seu">*</span> son obligatorios.
                </p>
            </div>
        </div>
    </div>
</form>
