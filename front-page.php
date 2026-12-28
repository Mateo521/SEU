<?php
/**
 * Plantilla de la página de inicio — SEU UNSL
 * Arquitectura editorial completamente rediseñada desde cero:
 * Blanco (Hero) → Blanco (Noticias) → Papel (Extensión y Formación) →
 * Blanco (Agendas + Banner Centro Cultural) → Tinta oscura (Institucional y CAEX) →
 * Blanco (Atención y Red de Organismos) → Pie institucional.
 */
get_header();
?>

<main id="contenido">

    <?php get_template_part('template-parts/home/hero'); ?>

    <?php get_template_part('template-parts/home/noticias'); ?>

    <?php get_template_part('template-parts/home/accesos-prioritarios'); ?>

    <?php get_template_part('template-parts/home/agendas'); ?>

    <?php get_template_part('template-parts/home/institucional'); ?>

    <?php get_template_part('template-parts/home/accesos'); ?>

</main>

<?php get_footer(); ?>
