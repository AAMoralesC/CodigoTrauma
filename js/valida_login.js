document.addEventListener('DOMContentLoaded', function () {
    
    const form = document.querySelector('form');
    const rutField = document.getElementById('rut_usuario');
    const passwordField = document.getElementById('clave_usuario');

    
    form.addEventListener('submit', function (event) {
        // Validar el campo de RUT
        const rutValue = rutField.value.trim();
        const passwordValue = passwordField.value.trim();
        if (rutValue === '' || passwordValue === '' ) {
           // alert('El campo RUT es obligatorio')
            document.getElementById("obligatorio1").innerHTML='El rut es obligatorio';
            document.getElementById("obligatorio2").innerHTML='La contraseña es obligatorio';
            event.preventDefault(); // Evita que el formulario se envíe
            return;
        }


    });
});

// Función para formatear el RUT
function formatRut(rut) {
    rut = rut.replace(/\D/g, '');  // Eliminar caracteres no numéricos
    if (rut.length > 1) {
        const formattedRut = rut.slice(0, -1) + '-' + rut.slice(-1);
        return formattedRut;
    }
    return rut;
}

// Asociar la función de formato al evento 'input'
document.getElementById('rut_usuario').addEventListener('input', function () {
    const inputValue = this.value;
    const formattedRut = formatRut(inputValue);
    this.value = formattedRut;
});
