<?php
/**
 * Componente: Formulario dinámico de Inscripción para Capacitaciones
 * Accesible (etiquetas asociadas for/id, alto contraste y retroalimentación clara).
 */

$post_id      = get_the_ID();
$titulo_curso = get_the_title($post_id);
$arancel      = function_exists('get_field') ? get_field('arancel', $post_id) : '';

$es_gratuito = false;
if (empty($arancel) || stripos($arancel, 'gratuito') !== false || stripos($arancel, 'sin costo') !== false) {
    $es_gratuito = true;
}
?>

<?php if (isset($_GET['estado']) && $_GET['estado'] === 'exito') : ?>
    <div class="mb-8 rounded-sm border border-emerald-300 border-l-4 border-l-emerald-700 bg-emerald-50 p-6 text-emerald-950" role="status">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined mt-0.5 text-[22px] text-emerald-700" aria-hidden="true">check_circle</span>
            <div>
                <h3 class="font-sans text-lg font-bold">¡Inscripción enviada con éxito!</h3>
                <p class="mt-1 text-sm leading-relaxed text-emerald-900">
                    Registramos tus datos correctamente. A la brevedad recibirás un correo de confirmación con los detalles de la capacitación.
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>

<form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST" enctype="multipart/form-data" class="space-y-7">

    <input type="hidden" name="action" value="procesar_inscripcion_capacitacion">
    <input type="hidden" name="capacitacion_id" value="<?php echo esc_attr($post_id); ?>">
    <input type="hidden" name="capacitacion_titulo" value="<?php echo esc_attr($titulo_curso); ?>">
    <?php wp_nonce_field('inscripcion_nonce', 'inscripcion_nonce_field'); ?>


    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-seu">Inscripción</p>
        <h3 class="mt-1 font-sans text-2xl font-bold tracking-tight text-ink">
            Completá tus datos para participar
        </h3>
        <p class="mt-1 text-sm text-[#52525b]">
            Los campos marcados con <span class="font-bold text-seu">*</span> son obligatorios.
        </p>

        <?php if (!$es_gratuito) : ?>
            <div class="mt-5 rounded-sm border border-neutral-200 border-l-4 border-l-seu bg-paper p-5 text-sm text-ink">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-200 pb-3">
                    <h4 class="font-bold text-ink">Datos bancarios para abonar el arancel</h4>
                    <span class="rounded-sm bg-seu px-2.5 py-0.5 text-xs font-bold text-white">
                        <?php echo esc_html($arancel); ?>
                    </span>
                </div>

                <dl class="mt-3.5 grid grid-cols-1 gap-x-6 gap-y-2.5 text-xs sm:grid-cols-2 sm:text-sm">
                    <div>
                        <dt class="font-bold text-[#52525b]">Titular</dt>
                        <dd class="text-ink">Fundación Universidad Nacional de San Luis</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-[#52525b]">CUIT / Condición</dt>
                        <dd class="text-ink">30-64873112-0 · IVA Exento</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-[#52525b]">CBU (Banco Santander — Suc. 0282)</dt>
                        <dd class="font-bold tabular-nums text-ink">0720282920000000267722</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-[#52525b]">Alias / Cuenta Corriente</dt>
                        <dd class="font-bold text-ink">GRINGO.CACTUS.TIMON · Cta. 2677/2</dd>
                    </div>
                </dl>

                <p class="mt-3.5 border-t border-neutral-200 pt-3 text-xs text-[#52525b]">
                    Gastos bancarios a cargo del solicitante. Se recomienda abonar mediante transferencia y adjuntar el comprobante debajo.
                </p>
            </div>
        <?php else : ?>
            <div class="mt-5 flex items-center gap-3 rounded-sm border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-bold text-emerald-950">
                <span class="material-symbols-outlined text-[20px] text-emerald-700" aria-hidden="true">verified</span>
                <span>Esta capacitación es gratuita. Completá el formulario para reservar tu lugar.</span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Campos del formulario -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        <div>
            <label for="insc-nombre" class="lbl">Apellido/s y Nombre/s <span class="text-seu">*</span></label>
            <input id="insc-nombre" type="text" name="nombre_completo" autocomplete="name" class="fld" required>
        </div>

        <div>
            <label for="insc-correo" class="lbl">Correo electrónico <span class="text-seu">*</span></label>
            <input id="insc-correo" type="email" name="correo" autocomplete="email" class="fld" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="insc-dni" class="lbl">DNI <span class="text-seu">*</span></label>
                <input id="insc-dni" type="text" name="dni" inputmode="numeric" class="fld" required>
            </div>
            <div>
                <label for="insc-edad" class="lbl">Edad <span class="text-seu">*</span></label>
                <input id="insc-edad" type="number" name="edad" min="16" max="110" class="fld" required>
            </div>
        </div>

        <div>
            <label for="insc-telefono" class="lbl">Teléfono de contacto <span class="text-seu">*</span></label>
            <input id="insc-telefono" type="tel" name="telefono" autocomplete="tel" class="fld" required>
        </div>

        <?php if (!$es_gratuito) : ?>
            <div class="sm:col-span-2">
                <label for="insc-comprobante" class="lbl">Comprobante de pago <span class="text-seu">*</span> <span class="font-normal text-[#57575e]">(PDF, JPG o PNG — máx. 10 MB)</span></label>
                <input
                    id="insc-comprobante"
                    type="file"
                    name="comprobante"
                    accept=".pdf,.jpg,.jpeg,.png"
                    class="fld file:mr-4 file:rounded-sm file:border-0 file:bg-ink file:px-3.5 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-seu"
                    required>
            </div>
        <?php endif; ?>

        <fieldset class="sm:col-span-2">
            <legend class="lbl">Pertenencia / Ocupación <span class="text-seu">*</span></legend>
            <div class="mt-2 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                <?php
                $ocupaciones = array('Docente UNSL', 'Nodocente UNSL', 'Estudiante UNSL', 'Otro');
                foreach ($ocupaciones as $idx => $op) :
                ?>
                    <label class="flex cursor-pointer items-center gap-2 rounded-sm border border-neutral-300 bg-white px-3.5 py-2.5 text-sm font-bold text-ink transition-colors has-[:checked]:border-seu has-[:checked]:bg-seu-soft has-[:checked]:text-seu hover:border-neutral-400">
                        <input
                            type="radio"
                            name="ocupacion"
                            value="<?php echo esc_attr($op); ?>"
                            class="accent-[#8a0c18]"
                            <?php echo $idx === 0 ? 'required' : ''; ?>>
                        <span><?php echo esc_html($op); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="sm:col-span-2">
            <label for="insc-comentarios" class="lbl">Comentarios o consultas adicionales <span class="font-normal text-[#57575e]">(opcional)</span></label>
            <textarea id="insc-comentarios" name="comentarios" rows="3" class="fld"></textarea>
        </div>

    </div>

    <div class="flex flex-col items-start gap-3 border-t border-neutral-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
        <button
            type="submit"
            class="inline-flex w-full items-center justify-center gap-2 rounded-sm bg-seu px-8 py-3.5 text-sm font-bold text-white transition-colors hover:bg-seu-dark sm:w-auto">
            <span>Enviar inscripción</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
        </button>
        <p class="text-xs text-[#52525b]">
            Tus datos se usan exclusivamente para la gestión académica de la SEU.
        </p>
    </div>

</form>
