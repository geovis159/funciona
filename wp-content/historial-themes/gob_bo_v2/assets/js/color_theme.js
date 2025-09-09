document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;

    themeToggle.addEventListener('click', function() {
        const userTheme = localStorage.getItem('theme');
        if(userTheme === 'dark'){
            body.classList.remove('dark-mode');
            body.classList.add('light-mode');
        }else{
            body.classList.remove('light-mode');
            body.classList.add('dark-mode');
        }
        // body.classList.toggle('dark-mode');
        // Guarda la preferencia del usuario en localStorage para recordar su elección
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
        cambiarButton(userTheme);
    });

    // Recupera la preferencia del usuario al cargar la página
    const userTheme = localStorage.getItem('theme');
    const iconoTema = document.getElementById('icono-tema'); 
    if (userTheme === 'dark') {
        body.classList.add('dark-mode');
        iconoTema.classList.add('bi-brightness-high-fill')
    }else {
        iconoTema.classList.add('bi-moon-fill')
        localStorage.setItem('theme', 'light');
        body.classList.add('light-mode');
    }
});

function cambiarButton (tema){
    const iconoTema = document.getElementById('icono-tema');    
    if (tema=='dark') {
        iconoTema.classList.remove('bi-brightness-high-fill')
        iconoTema.classList.add('bi-moon-fill')
    } else {
        iconoTema.classList.remove('bi-moon-fill')
        iconoTema.classList.add('bi-brightness-high-fill')
    }
    

}