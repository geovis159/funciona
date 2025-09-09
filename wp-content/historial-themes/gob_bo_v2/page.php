<?php

get_header();

?>
<div class="container p-4">
    <br>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="entry-content">
            <?php
            the_title('<h1 class="entry-title">', '</h1>');
            the_content();

            ?>
        </div>


    </article><!-- #post-<?php the_ID(); ?> -->
</div>


<?php
get_footer();
