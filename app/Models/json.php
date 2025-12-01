<?php

class JsonDb {
    function __construct(string $rutaArchivo) {
        $this->rutaArchivo = $rutaArchivo;

        if(!file_exists($rutaArchivo)) {
            file_put_contents($rutaArchivo, "");
        }
    }

    function leer(): array {
        $textoArchivo = file_get_contents($this->rutaArchivo);

        if(empty($textoArchivo)) {
            return [];
        }

        $contenidoArray = json_decode($textoArchivo, true);
        $Error = $contenidoArray == null;

        if($Error) {
            return [];
        }

        return $contenidoArray;
        
    }

    function escribir(array $contenido) {
        $contenidoJson = json_encode($contenido, JSON_PRETTY_PRINT);
        file_put_contents($this->rutaArchivo, $contenidoJson);
    }
}

?>