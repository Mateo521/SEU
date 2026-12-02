<?php

/**
 * Plantilla de la página de inicio
 */
get_header();
?>

<main id="contenido">

    <?php get_template_part('template-parts/home/hero'); ?>

    <?php get_template_part('template-parts/home/noticias'); ?>


    <?php get_template_part('template-parts/home/institucional'); ?>

    <?php get_template_part('template-parts/home/accesos-prioritarios'); ?>

    <?php get_template_part('template-parts/home/accesos-frecuentes'); ?>

    

   

    <?php get_template_part('template-parts/home/agendas'); ?>

    <?php get_template_part('template-parts/home/accesos'); ?>

    <?php get_template_part('template-parts/home/politicas'); ?>

</main>

<?php get_footer(); ?>