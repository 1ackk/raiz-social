<?php

// Funciones peligrosas (eval, exec, unserialize, md5, rand...) y restos de depuración
arch('no usa funciones inseguras')->preset()->security();
arch('no deja código de depuración')->preset()->php();
arch('no usa dd ni dump')->expect(['dd', 'ddd', 'dump'])->not->toBeUsed();

// En producción la configuración va en caché y env() devuelve null
arch('env() solo se usa en config/')->expect('env')->not->toBeUsedIn('App');

arch('los modelos no dependen de la capa HTTP')
    ->expect('App\Models')
    ->not->toUse(['App\Http', 'Illuminate\Http\Request']);
