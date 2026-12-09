## Sistema de Buses - POO - MVC - PSR/Composer. 

<p align="center">
Este es el Segundo ejercicio del proyecto #7 de Programación Orientada a Objetos. 
Este sistema se encarga de gestionar los procesos contables de los buses usando POO, el patron **MVC** (Model-View-Controller) y PSR por medio de COMPOSER.
</p>

## ¿Qué hace?
- Se encarga de recibir información del bus como la placa, la capacidad de los pasajeros del bus y el precio que recibe por subir al bus. 
- Se evalúa por medio de métodos la cantidad de pasajeros que suben y bajan del bus, el dinero acumulado, los pasajeros actuales y los pasajeros totales. 
- Se Muestra por medio de mostrar Info 'return' la placa del bus, el precio del pasaje, su capacidad límite de pasajeros, pasajeros totales y el dinero acumulado. 
- Se separa la lógica por capas: Model - View - Controller and Index.php
- Se aplica POO con Abstracción y Encapsulamiento en este ejercicio. 

> [!note]
> Se aplica la abstracción al modelar un bus mediante sus atributos y acciones como subir y bajar del bus y el encapsulamiento al declarar sus propiedades como private, protegiendo los datos y asegurando que solo se modifiquen mediante métodos con validaciones de capacidad.

## Funciones Utilizadas. 

| Método | ¿Para qué sirve? |
| --- | --- |
| "public function subirPasajeros()" | Suma los pasajeros que llegan si hay cupo disponible, sino no suben.|
| "public function bajarPasajeros()" | Resta la cantidad de pasajeros que se bajan del bus teniendo en cuenta que NO se bajan más de los que no existen. |
| "public function mostrarInfo()" | Muestra la información por medio de un return. |
| "public function getPlaca()" | Obtiene la placa del bus. |
| "public function getPasajerosActuales()" | Menciona cuantos pasajeros van en el bus en ese momento.|
| "public function getDineroAcumulado()" |  Menciona cuanto dinero lleva acumulado por los pasajeros que se han subido.|

## Estructura del proyecto. 

- Buses 2.Composer/
    - index.php
    - composer.json
    - README.md
    - src/
        - Model/
            - Bus.php
        - View/
            - VistaBus.php
        - Controller/
            - ControllerBus.php
    - vendor/