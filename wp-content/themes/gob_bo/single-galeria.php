<?php

get_header();
$multimedias = get_post_meta(get_the_ID(), '_galeria_imagenes', true);


?>
<img style="position: absolute; z-index: -1;" height="320" width="auto"
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/alpha-web-body.png'); ?>" alt="Bolivia">

<div id="galeria" class="container pt-0 detalle-nota fondo-default">
    <?php
    if ($post) {
    ?>
        <div class="row">
            <div class='col-sm-8'>
                <div class="py-4" style='border: none;'>
                    <div class="card-body pt-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <?php echo get_field('titulo'); ?>
                                </li>

                            </ol>
                        </nav>
                    </div>

                </div>
            </div>



        </div>
        <div class="texto-default">


            <div class="py-2" style='border: none;'>

                <div class="card-body pt-0">

                    <h2><?php echo get_field('titulo'); ?></h2>

                    <h4 class="card-title"><?php echo get_field('lugar'); ?>, <?php echo the_date(); ?>
                    </h4>

                    <div class="row mt-3 gallery" onclick="openLightbox(event)">
                        <?php if ($multimedias):
                            foreach ($multimedias as $media):
                        ?>

                                <?php if ($media['tipo'] !== 'video'): ?>
                                    <div class="col-12 col-md-6">
                                        <img style="object-fit: cover; cursor:zoom-in" src="<?php echo esc_url($media['url']) ?>" alt="" height="300px" width="100%">
                                        <hr>
                                        <p class="texto-imagen"><?php echo $media['descripcion'] ?></p>
                                        <hr>
                                    </div>
                                <?php else: ?>
                                    <div class="col-12 col-md-6">
                                        <video controls src="<?php echo esc_url($media['url']); ?>" autoplay height="300px" width="100%">
                                            Tu navegador no admite el elemento <code>video</code>.
                                        </video>
                                        <hr>
                                        <p class="texto-imagen"><?php echo $media['descripcion'] ?></p>
                                        <hr>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- <div class="card-footer bg-transparent border-success">Footer</div> -->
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
            <button id="prev-btn" class="btn" onclick="changeImage(-1)">&nbsp;<i
                    class="bi bi-caret-left-fill"></i>&nbsp;</button>
            <button id="next-btn" class="btn" onclick="changeImage(1)">&nbsp;<i
                    class="bi bi-caret-right-fill"></i>&nbsp;</button>
        </div>

    <?php
    } else {
        echo 'No hay registro';
    }
    ?>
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