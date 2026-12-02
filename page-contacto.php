<?php

/**
 * Template Name: Página contacto
 */
get_header();

$estado = isset($_GET['contacto']) ? sanitize_text_field($_GET['contacto']) : '';
?>

<main id="contenido" class="bg-paper py-6 text-ink " style="font-family: 'Poppins', sans-serif;">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


    

        <div class="grid grid-cols-1 border border-neutral-200 lg:grid-cols-12">


            <aside class="flex flex-col justify-between bg-seu p-8 text-white sm:p-10 lg:col-span-4">
                <div>
                    <div class="mb-8 flex items-center justify-between border-b border-white/15 pb-5">
                        <div>
                            <span class="block text-[10px] font-medium uppercase tracking-[0.2em] text-neutral-400">
                                Canales directos
                            </span>
                            <h2 class="mt-1 font-sans text-2xl font-light tracking-tight text-white">
                                Información
                            </h2>
                        </div>
                    </div>

                    <dl class="divide-y divide-white/10 text-sm">
                        <div class="flex items-start gap-4 py-4 first:pt-0">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-neutral-400 [font-variation-settings:'wght'_200]">location_on</span>
                            <div>
                                <dt class="text-[11px] font-medium uppercase tracking-wider text-neutral-400">Ubicación</dt>
                                <dd class="mt-1 leading-relaxed text-neutral-200">
                                    Av. Ejército de los Andes 950, 2° piso<br>San Luis, Argentina
                                </dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 py-4">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-neutral-400 [font-variation-settings:'wght'_200]">schedule</span>
                            <div>
                                <dt class="text-[11px] font-medium uppercase tracking-wider text-neutral-400">Horario de atención</dt>
                                <dd class="mt-1 text-neutral-200">Lunes a viernes, de 8:00 a 14:00 hs</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 py-4">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-neutral-400 [font-variation-settings:'wght'_200]">mail</span>
                            <div>
                                <dt class="text-[11px] font-medium uppercase tracking-wider text-neutral-400">Correo electrónico</dt>
                                <dd class="mt-1">
                                    <a href="mailto:seu@unsl.edu.ar" class="text-neutral-200 underline decoration-white/30 underline-offset-4 transition hover:text-white">
                                        seu@unsl.edu.ar
                                    </a>
                                </dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="mt-10 border-t border-white/15 pt-6 text-xs leading-relaxed text-neutral-400">
                    Los campos marcados con asterisco (*) son obligatorios para poder responder tu consulta.
                </div>
            </aside>


            <div class="bg-white p-8 sm:p-10 lg:col-span-8 lg:p-12">

                <?php if ($estado === 'ok') : ?>
                    <div role="status" class="mb-8 flex items-start gap-3 border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                        <span class="material-symbols-outlined shrink-0 text-[20px] text-emerald-700">check_circle</span>
                        <div>
                            <strong class="block font-medium">Consulta enviada correctamente</strong>
                            <span>Recibimos tu mensaje. Un asesor de la secretaría se pondrá en contacto a la brevedad.</span>
                        </div>
                    </div>
                <?php elseif ($estado === 'error_campos') : ?>
                    <div role="alert" class="mb-8 flex items-start gap-3 border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                        <span class="material-symbols-outlined shrink-0 text-[20px] text-red-700">error</span>
                        <div>
                            <strong class="block font-medium">Faltan datos obligatorios</strong>
                            <span>Revisá que el nombre, correo electrónico válido, teléfono y descripción estén completos.</span>
                        </div>
                    </div>
                <?php elseif ($estado === 'error_envio') : ?>
                    <div role="alert" class="mb-8 flex items-start gap-3 border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                        <span class="material-symbols-outlined shrink-0 text-[20px] text-red-700">error</span>
                        <div>
                            <strong class="block font-medium">No se pudo enviar el mensaje</strong>
                            <span>Hubo un inconveniente técnico al procesar el envío. Intentá nuevamente en unos minutos.</span>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="space-y-6">
                    <input type="hidden" name="action" value="seu_enviar_contacto">
                    <?php wp_nonce_field('seu_contacto_action', 'seu_contacto_nonce'); ?>


                    <div class="hidden" aria-hidden="true">
                        <label for="sitio_web">No completar este campo</label>
                        <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label for="nombre" class="mb-2 block text-xs font-medium uppercase tracking-wider text-neutral-600">
                                Nombre completo *
                            </label>
                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                required
                                placeholder="Ingresá tu nombre y apellido"
                                class="w-full border border-neutral-300 bg-white px-4 py-3 text-sm text-ink placeholder:text-neutral-400 transition focus:border-neutral-950 focus:outline-none">
                        </div>


                        <div>
                            <label for="correo" class="mb-2 block text-xs font-medium uppercase tracking-wider text-neutral-600">
                                Correo electrónico *
                            </label>
                            <input
                                type="email"
                                id="correo"
                                name="correo"
                                required
                                placeholder="nombre@ejemplo.com"
                                class="w-full border border-neutral-300 bg-white px-4 py-3 text-sm text-ink placeholder:text-neutral-400 transition focus:border-neutral-950 focus:outline-none">
                        </div>


                        <div>
                            <label for="telefono" class="mb-2 block text-xs font-medium uppercase tracking-wider text-neutral-600">
                                Teléfono *
                            </label>
                            <input
                                type="tel"
                                id="telefono"
                                name="telefono"
                                required
                                placeholder="+54 9 266 ..."
                                class="w-full border border-neutral-300 bg-white px-4 py-3 text-sm text-ink placeholder:text-neutral-400 transition focus:border-neutral-950 focus:outline-none">
                        </div>


                        <div class="sm:col-span-2">
                            <label for="tipo" class="mb-2 block text-xs font-medium uppercase tracking-wider text-neutral-600">
                                Tipo de consulta
                            </label>
                            <select
                                id="tipo"
                                name="tipo"
                                class="w-full border border-neutral-300 bg-white px-4 py-3 text-sm text-ink transition focus:border-neutral-950 focus:outline-none">
                                <option value="Consulta general">Consulta general</option>
                                <option value="Gestión de usuario">Gestión de usuario</option>
                                <option value="Gestión estrategia formativa">Gestión estrategia formativa</option>
                                <option value="Centro cultural">Centro cultural</option>
                                <option value="Becas">Becas</option>
                            </select>
                        </div>


                        <div class="sm:col-span-2">
                            <label for="descripcion" class="mb-2 block text-xs font-medium uppercase tracking-wider text-neutral-600">
                                Descripción *
                            </label>
                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="5"
                                required
                                placeholder="Detallá tu consulta..."
                                class="w-full border border-neutral-300 bg-white px-4 py-3 text-sm text-ink placeholder:text-neutral-400 transition focus:border-neutral-950 focus:outline-none"></textarea>
                        </div>
                    </div>


                    <!-- <div class="g-recaptcha" data-sitekey="TU_SITE_KEY"></div> -->

                    <div class="flex flex-col items-start justify-between gap-4 border-t border-neutral-200 pt-6 sm:flex-row sm:items-center">
                        <p class="max-w-sm text-xs leading-relaxed text-neutral-500">
                            Al momento de enviar el formulario, un asesor de la secretaría se pondrá en contacto con usted.
                        </p>

                        <button
                            type="submit"
                            class="group inline-flex shrink-0 items-center gap-3 bg-neutral-950 px-7 py-3.5 text-sm font-medium text-white transition hover:bg-seu">
                            <span>Enviar consulta</span>
                            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5 [font-variation-settings:'wght'_300]">east</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>