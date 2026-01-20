<?php
/**
 * Template padrão - MOSTRA APENAS CONTEÚDO DO WORDPRESS
 */
get_header();
?>

<main class="min-h-screen">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            the_content();
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>