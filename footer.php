<?php

/**
 * Footer SEU UNSL — Diseño Institucional Accesible
 */
?>


<section class="dark-surface w-full border-t-[3px] border-seu bg-svg-politicas" aria-labelledby="politicas-inclusion-title">
  <div class="mx-auto max-w-7xl px-4 py-12">
    <div class="mb-7 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">


      <h2 id="politicas-inclusion-title" class="mt-1 font-sans text-xl font-bold text-white sm:text-2xl">
        Políticas de inclusión, género y cuidado integral
      </h2>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <div class="overflow-hidden rounded-sm   p-2">
        <img
          src="<?php echo esc_url(get_template_directory_uri() . '/images/500x150discapacidad.jpg'); ?>"
          alt="Políticas de inclusión y discapacidad UNSL"
          loading="lazy"
          class="size-full object-contain">
      </div>
      <div class="overflow-hidden rounded-sm   p-2">
        <img
          src="<?php echo esc_url(get_template_directory_uri() . '/images/500x150prevencionconsumos.jpg'); ?>"
          alt="Políticas de prevención de consumos problemáticos UNSL"
          loading="lazy"
          class="size-full object-contain">
      </div>
      <div class="overflow-hidden rounded-sm   p-2">
        <img
          src="<?php echo esc_url(get_template_directory_uri() . '/images/500x150protocolo.jpg'); ?>"
          alt="Protocolo institucional ante situaciones de violencia de género UNSL"
          loading="lazy"
          class="size-full object-contain">
      </div>
    </div>
  </div>
</section>

<!-- Pie institucional -->
<footer class="border-t border-neutral-200  text-ink">
  <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4 sm:px-6 lg:px-8">

    <div>
      <img src="<?php echo esc_url(get_template_directory_uri() . '/logo-unsl.png'); ?>" alt="Logo Universidad Nacional de San Luis" class="h-14 w-auto">
      <h2 class="mt-5 text-sm font-bold uppercase tracking-[0.12em] text-ink">Información Institucional</h2>
      <address class="mt-3 space-y-2 text-sm not-italic text-[#404045]">
        <p>Ejército de los Andes 950, San Luis</p>
        <p>Tel: +54 (0266) 4520300</p>
        <p>
          <a href="https://maps.google.com/?q=Ejercito+de+los+Andes+950,+San+Luis" target="_blank" rel="noopener noreferrer" class="font-bold text-seu hover:underline">
            Ver en Google Maps
          </a>
        </p>
      </address>
    </div>

    <div>
      <img src="<?php echo esc_url(get_template_directory_uri() . '/logo-seu.png'); ?>" alt="Logo Secretaría de Extensión Universitaria" class="h-14 w-auto">
      <h2 class="mt-5 text-sm font-bold uppercase tracking-[0.12em] text-ink">Contactos Frecuentes</h2>
      <ul class="mt-3 space-y-2 text-sm text-[#404045]">
        <li>Internos: 5123 / 5321</li>
        <li>2° Piso Edificio Rectorado — Ala A</li>
        <li>
          <a href="mailto:seu.unsl@gmail.com" class="font-bold text-seu hover:underline">seu.unsl@gmail.com</a>
        </li>
      </ul>
    </div>

    <div>
      <h2 class="text-sm font-bold uppercase tracking-[0.12em] text-ink">Redes Sociales</h2>
      <ul class="mt-4 space-y-3 text-sm font-bold text-[#404045]">
        <li>
          <a href="#" class="inline-flex items-center gap-2.5 transition-colors hover:text-seu">
            <span class="material-symbols-outlined text-[19px] text-seu" aria-hidden="true">public</span>
            <span>Facebook</span>
          </a>
        </li>
        <li>
          <a href="#" class="inline-flex items-center gap-2.5 transition-colors hover:text-seu">
            <span class="material-symbols-outlined text-[19px] text-seu" aria-hidden="true">photo_camera</span>
            <span>Instagram</span>
          </a>
        </li>
        <li>
          <a href="#" class="inline-flex items-center gap-2.5 transition-colors hover:text-seu">
            <span class="material-symbols-outlined text-[19px] text-seu" aria-hidden="true">smart_display</span>
            <span>YouTube</span>
          </a>
        </li>
      </ul>
    </div>

    <div>
      <h2 class="text-sm font-bold uppercase tracking-[0.12em] text-ink">Mapa de Sitio</h2>
      <ul class="mt-4 space-y-2 text-sm text-[#404045]">
        <li><a href="<?php echo esc_url(home_url('/institucional')); ?>" class="transition-colors hover:text-seu hover:underline">Institucional</a></li>
        <li><a href="<?php echo esc_url(home_url('/proyectos')); ?>" class="transition-colors hover:text-seu hover:underline">Proyectos y Programas</a></li>
        <li><a href="<?php echo esc_url(home_url('/capacitaciones')); ?>" class="transition-colors hover:text-seu hover:underline">Capacitaciones y Diplomaturas</a></li>
        <li><a href="<?php echo esc_url(home_url('/centro-cultural')); ?>" class="transition-colors hover:text-seu hover:underline">Centro Cultural y Reservas</a></li>
        <li><a href="<?php echo esc_url(home_url('/contacto')); ?>" class="transition-colors hover:text-seu hover:underline">Contacto</a></li>
      </ul>
      <div class="mt-6 flex flex-wrap gap-3 border-t border-neutral-200 pt-5 text-sm font-bold">
        <button type="button" data-open="modalLogin" class="rounded-sm border border-ink px-4 py-2 text-ink transition-colors hover:bg-ink hover:text-white">
          Ingreso
        </button>
        <button type="button" data-open="modalRegistro" class="rounded-sm bg-seu px-4 py-2 text-white transition-colors hover:bg-seu-dark">
          Registrarse
        </button>
      </div>
    </div>

  </div>

  <div class="border-t border-neutral-200 bg-paper py-5">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-center text-xs font-bold text-[#52525b] sm:flex-row sm:px-6 lg:px-8">
      <span>© <?php echo esc_html(date('Y')); ?> Secretaría de Extensión Universitaria · Universidad Nacional de San Luis</span>
      <a href="#contenido" class="text-seu hover:underline">Volver arriba</a>
    </div>
  </div>
</footer>

<?php get_template_part('template-parts/modals/capacitacion'); ?>
<?php get_template_part('template-parts/modals/login'); ?>
<?php get_template_part('template-parts/modals/registro'); ?>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Modals Logic
    const modals = document.querySelectorAll('dialog');
    const triggers = document.querySelectorAll('[data-open]');
    const closers = document.querySelectorAll('[data-close]');

    triggers.forEach(btn => {
      btn.addEventListener('click', () => {
        const modalId = btn.getAttribute('data-open');
        const dialog = document.getElementById(modalId);
        if (dialog) dialog.showModal();
      });
    });

    closers.forEach(btn => {
      btn.addEventListener('click', () => {
        btn.closest('dialog').close();
      });
    });

    modals.forEach(dialog => {
      dialog.addEventListener('click', (e) => {
        if (e.target === dialog) dialog.close();
      });
    });
  });
</script>

<?php wp_footer(); ?>
</body>

</html>