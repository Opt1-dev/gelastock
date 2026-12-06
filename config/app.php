<?php

/*
 * Solo se sobrescriben las opciones que cambian respecto a los valores
 * por defecto del framework; el resto se toma de Laravel.
 */
return [

    'name' => env('APP_NAME', 'GelaStock'),

    'timezone' => env('APP_TIMEZONE', 'Europe/Madrid'),

    'locale' => env('APP_LOCALE', 'es'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'es'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'es_ES'),

];
