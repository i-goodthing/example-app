<?php

function add(animal $animal): void {
    global $animales;
    array_push($animales, $animal);
}

function getAll(): array {
    global $animales;
    return $animales;
}