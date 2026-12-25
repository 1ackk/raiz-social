<?php

// Mensajes de los errores HTTP que genera Laravel, por estado
return [
    401 => 'Tienes que iniciar sesión.',
    403 => 'No tienes permiso para hacer esto.',
    404 => 'No existe o ya no está disponible.',
    405 => 'Esta ruta no admite ese método.',
    413 => 'La petición pesa demasiado.',
    419 => 'La página ha caducado. Vuelve a intentarlo.',
    429 => 'Demasiados intentos. Espera un momento y vuelve a probar.',
    500 => 'Ha ocurrido un error en el servidor.',
];
