<?php
/**
 * Template Name: Direcciones_Prueba
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <section class="direccion-form">
            <h2>Crear Nueva Dirección</h2>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="crud_direcciones">
                <?php wp_nonce_field('crud_direcciones', 'crud_direcciones_nonce'); ?>
                <input type="text" name="titulo" placeholder="Título" required><br>
                <textarea name="contenido" placeholder="Contenido" required></textarea><br>
                <input type="submit" name="crear_direccion" value="Crear Dirección">
            </form>
        </section>

        <section class="direcciones-lista">
            <h2>Listado de Direcciones</h2>
            <?php
            $direcciones = get_posts(
                array(
                    'post_type' => 'direcciones',
                    'posts_per_page' => -1,
                )
            );

            if ($direcciones):
                foreach ($direcciones as $direccion): ?>
                    <div class="direccion-item">
                        <h3>
                            <?php echo $direccion->post_title; ?>
                        </h3>
                        <p>
                            <?php echo $direccion->post_content; ?>
                        </p>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <input type="hidden" name="action" value="crud_direcciones">
                            <?php wp_nonce_field('crud_direcciones', 'crud_direcciones_nonce'); ?>
                            <input type="hidden" name="id_direccion" value="<?php echo $direccion->ID; ?>">
                            <input type="text" name="titulo" value="<?php echo $direccion->post_title; ?>" required><br>
                            <textarea name="contenido" required><?php echo $direccion->post_content; ?></textarea><br>
                            <input type="submit" name="actualizar_direccion" value="Actualizar">
                            <input type="submit" name="eliminar_direccion" value="Eliminar">
                        </form>
                    </div>
                <?php endforeach;
            else:
                echo '<p>No hay direcciones.</p>';
            endif;
            ?>
        </section>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>