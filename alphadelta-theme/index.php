<?php
/**
 * AlphaDelta - Template Principal
 */

get_header();
?>

<!-- Container principal -->
<div class="container mx-auto px-4 py-8">
    
    <?php
    // IMPORTANTE: Este é o LOOP do WordPress
    // Se houver conteúdo criado por você, ele aparece aqui
    if (have_posts()) :
        while (have_posts()) : the_post();
            ?>
            <!-- Conteúdo da página -->
            <div class="content-area">
                <?php the_content(); ?>
            </div>
            <?php
        endwhile;
    else :
        // Se não houver conteúdo criado
        echo '<p class="text-center text-gray-600">Crie uma página no WordPress para ver seu conteúdo aqui.</p>';
    endif;
    ?>
    
</div>

<?php get_footer(); ?>