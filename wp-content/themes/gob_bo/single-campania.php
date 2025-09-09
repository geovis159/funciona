<?php

get_header();
$imagenes = get_post_meta(get_the_ID(), '_campania_imagenes', true);
?>
<img style="position: absolute; z-index: -1;" height="320" width="auto" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div class="container pt-4 fondo-default detalle-campaña" id="galeria">
    <?php if ($post) { ?>
        <div class="row">
            <!-- Columna principal -->
            <div class="col-sm-9">
                <div class="py-4">
                    <div class="card-body">
                        <!-- Título -->
                        <h2 class="mb-4"><?php echo get_field('titulo'); ?></h2>
                        <small>
                            <p class='card-text texto-default'> Fecha de inicio | <b class="px-2 ">
                                    <?php echo get_field('fecha_inicio'); ?>
                                </b>
                                Fecha de finalización <b class="px-2 ">
                                    <?php echo get_field('fecha_fin'); ?>
                                </b>

                            </p>
                        </small>
                        <div class="text-lg-end texto-default">
                            <?php
                            // Implementando hook rede social
                            get_template_part('template/compartir-redes-sociales');
                            ?>

                        </div>

                        <!-- Imagen principal -->
                        <div class="mb-4">
                            <img src="<?php echo esc_url(get_field('imagen')['url']); ?>" class="img-fluid" alt="Imagen de la campaña">
                        </div>
                        <div class="pt-2 texto-default" style="text-align: justify;"><?php echo get_field('detalle'); ?></div>
                        <div class="row mt-3 gallery texto-default" onclick="openLightbox(event)">
                            <?php if ($imagenes):
                                foreach ($imagenes as $imagen):
                            ?>
                                    <div class="col-12 col-md-6">
                                        <img style="object-fit: cover; cursor:zoom-in" src="<?php echo esc_url($imagen['url']) ?>" alt="" height="300px" width="100%">
                                        <hr>
                                        <p class="texto-imagen"><?php echo $imagen['descripcion'] ?></p>
                                        <hr>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="lightbox">
            <button id="close-btn" type="button" class="btn-close" onclick="closeLightbox()"></button>
            <!-- Main lightbox image -->
            <img id="lightbox-img" src="" alt="lightbox image">

            <!-- Thumbnails container -->
            <div id="thumbnail-container">
                <!-- Thumbnails will be added dynamically using JavaScript -->
            </div>

            <!-- Previous and Next buttons -->
            <button id="prev-btn" class="btn" onclick="changeImage(-1)">&nbsp;<i class="bi bi-caret-left-fill"></i>&nbsp;</button>
            <button id="next-btn" class="btn" onclick="changeImage(1)">&nbsp;<i class="bi bi-caret-right-fill"></i>&nbsp;</button>
        </div>
    <?php } else { ?>
        <!-- Mensaje en caso de que no haya contenido -->
        <p>No hay registro disponible.</p>
    <?php } ?>
</div>
<?php
get_footer();
?>

<script>
    let currentIndex = 0;
    const images = document.querySelectorAll('.gallery img');
    const totalImages = images.length;

    function openLightbox(event) {
        console.log('CLIC en imagne', event)
        if (event.target.tagName === 'IMG') {
            const clickedIndex = Array.from(images).indexOf(event.target);
            currentIndex = clickedIndex;
            updateLightboxImage();
            document.getElementById('lightbox').style.display = 'flex';
        }
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
    }

    function changeImage(direction) {
        currentIndex += direction;
        if (currentIndex >= totalImages) {
            currentIndex = 0;
        } else if (currentIndex < 0) {
            currentIndex = totalImages - 1;
        }
        updateLightboxImage();
    }

    function updateLightboxImage() {
        const lightboxImg = document.getElementById('lightbox-img');
        const thumbnailContainer = document.getElementById('thumbnail-container');

        lightboxImg.src = images[currentIndex].src;

        thumbnailContainer.innerHTML = '';

        images.forEach((image, index) => {
            const thumbnail = document.createElement('img');
            thumbnail.src = image.src;
            thumbnail.alt = `Thumbnail ${index + 1}`;
            thumbnail.classList.add('thumbnail');
            thumbnail.addEventListener('click', () => updateMainImage(index));
            thumbnailContainer.appendChild(thumbnail);
        });

        const thumbnails = document.querySelectorAll('.thumbnail');
        thumbnails[currentIndex].classList.add('active-thumbnail');
    }

    function updateMainImage(index) {
        currentIndex = index;
        updateLightboxImage();
    }

    updateLightboxImage();

    document.addEventListener('keydown', function(e) {
        if (document.getElementById('lightbox').style.display === 'flex') {
            if (e.key === 'ArrowLeft') {
                changeImage(-1);
            } else if (e.key === 'ArrowRight') {
                changeImage(1);
            }
        }
    });
</script>