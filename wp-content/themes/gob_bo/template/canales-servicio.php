<div id="red-social">
    <div class="row mb-2">
        <div id="divider">
            <hr>
            <div>
                <h4>Redes sociales</h4>
            </div>
        </div>
    </div>
    <?php

    $post_type = 'red_social';
    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => -1,
        'fields' => 'ids'
    );

    $posts_query = new WP_Query($args);

    if ($posts_query->have_posts()) {
        while ($posts_query->have_posts()) {
            $posts_query->the_post();
            $post_id = get_the_ID();
            $enlace_red_social = get_field('enlace_red_social', $post_id)['url'] ?? "#";

            $red_social = obtener_red_social_por_url($enlace_red_social);
            if ($red_social !== false) {
    ?>

                <a href="<?php echo esc_url($enlace_red_social); ?>" class="me-4 text-reset" target="_blank">
                    <?php echo $red_social; ?>
                </a>

    <?php
            }
        }
        wp_reset_postdata();
    } else {
        echo 'No hay redes sociales.';
    }; ?>
</div>

<?php

function obtener_red_social_por_url($url)
{
    $redes_sociales = array(
        'facebook.com' => '<i class="bi bi-facebook fs-3"></i>',
        'twitter.com' => '<i class="bi bi-twitter fs-3"></i>',
        'instagram.com' => '<i class="bi bi-instagram fs-3"></i>',
        'youtube.com' => ' <i class="bi bi-youtube fs-3"></i>',
        'whatsapp.com' => '<i class="bi bi-whatsapp fs-3"></i>',
        'telegram.org' => '<i class="bi bi-telegram fs-3"></i>',
        'discord.com' => '<i class="bi bi-discord fs-3"></i>',
        'tiktok.com' => '<i class="bi bi-tiktok fs-3"></i>',
    );

    // Verifica si la URL contiene alguno de los dominios
    foreach ($redes_sociales as $dominio => $red_social) {
        if (strpos($url, $dominio) !== false) {
            return $red_social;
        }
    }

    return false;
}

?>