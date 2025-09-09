<?php
$page_id = get_the_ID();
$post_url = get_permalink($page_id);
?>


<style>
    /* Estilos del toast */
    #toast {
        visibility: hidden;
        min-width: 300px;
        margin-left: -125px;
        background-color: #333;
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 16px;
        position: absolute;
        z-index: 1;
        left: 30%;
        bottom: 10px;
        font-size: 16px;
        opacity: 0;
        transition: opacity 0.5s ease-in-out, bottom 0.5s;
    }

    #toast.show {
        visibility: visible;
        opacity: 1;
        bottom: 50px;
    }
</style>
<div id="red-social" class="m-0" style="border-bottom: 2px solid;">
    <div class="text-lg-end" style="position: relative;">
        <p class='mb-0 pb-0 ms-2 texto-default text-start'>
            <strong>Compartir</strong>
        </p>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $post_url; ?>" class="mx-3 text-reset" target="_blank">
            <i class="icon texto-default bi bi-facebook fs-3"></i>
        </a>
        <a href="https://wa.me/?text=¡Mira%20este%20sitio%20web!%20<?php echo $post_url; ?>" target="_blank" class="mx-3 text-reset">
            <i class="icon texto-default bi bi-whatsapp fs-3"></i>
        </a>
        <a href="https://twitter.com/intent/tweet?text=¡Mira%20este%20sitio%20web!%20<?php echo $post_url; ?>" class="mx-3 text-reset" target="_blank">
            <i class="icon texto-default bi bi-twitter-x fs-3"></i>
        </a>
        <a onclick="copyLink()" class="mx-3 text-reset" target="_blank" style="cursor: pointer;">
            <i class="icon texto-default bi bi-link fs-3"></i>
        </a>
        <div id="toast">¡Enlace copiado al portapapeles!</div>
    </div>


</div>
<script>
    function copyLink() {
        const link = window.location.href;
        navigator.clipboard.writeText(link).then(() => {
            showToast();
        });
    }

    function showToast() {
        const toast = document.getElementById("toast");
        toast.className = "show";
        setTimeout(() => {
            toast.className = toast.className.replace("show", "");
        }, 3000);
    }
</script>