document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('formLogin');
  const email = document.getElementById('email');
  const password = document.getElementById('password');

  function validarEmail(correo) {
    const regex = /^[\\w-.]+@([\\w-]+\\.)+[\\w-]{2,4}$/;
    return regex.test(correo);
  }

  function validarPassword(pass) {
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[!@#\\$%\\^&\\*]).{8,}$/;
    return regex.test(pass);
  }

  form.addEventListener('submit', function (e) {
    let valido = true;

    if (!validarEmail(email.value)) {
      email.classList.add('is-invalid');
      valido = false;
    } else {
      email.classList.remove('is-invalid');
    }

    if (!validarPassword(password.value)) {
      password.classList.add('is-invalid');
      valido = false;
    } else {
      password.classList.remove('is-invalid');
    }

    if (!valido) {
      e.preventDefault(); // Detiene el envío del formulario si hay errores
    }
  });
});
