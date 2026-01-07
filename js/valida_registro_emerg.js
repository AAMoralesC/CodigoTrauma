document.addEventListener("DOMContentLoaded", function() {
    const formulario = document.getElementById("formulario");
  
    formulario.addEventListener("submit", function(event) {
      const idTipoEmergencia = document.getElementById("id_tipo_emergencia");
      const descripcionEmergencia = document.getElementById("descripcion_emergencia");
      const cantPacientes = document.getElementById("cant_pacientes");
      const nivelEmergencia = document.getElementById("nivel_emergencia");
  
      if (idTipoEmergencia.value === "" || descripcionEmergencia.value === "" || cantPacientes.value === "" || nivelEmergencia.value === "") 
      {
        alert("Por favor, complete todos los campos obligatorios.");
        event.preventDefault(); // Evita que el formulario se envíe si faltan datos.
      }
      else
      {
          $(document).ready(function() {
            // Captura el evento submit del formulario
            $("#formulario").submit(function() {
              // Muestra el modal de carga
              $("#loadingModal").modal('show');
              
              
            });
          });
    
      }
    });
  });
  
