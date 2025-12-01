<?php


namespace App\Models;

class animales {

    public string $nombre;
    public string $edad;
    public string $peso;
    public string $tipoMascota;

    function __construct(string $nombre, string $edad, string $peso,  string $tipoMascota){
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->peso = $peso;
        $this->tipoMascota = $tipoMascota;
    }
}