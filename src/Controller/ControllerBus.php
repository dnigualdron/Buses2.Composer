<?php

namespace Controller;
use View\VistaBus;
use Model\Bus;

class ControllerBus{
    private $vista;  //Se le crea su propiedad privada llamada vista para usar la vista que ya se ha creado anteriormente.
    /**
     * @param VistaBus $vista
     */

    //Se le pasan los parámetros de que vamos a usar la vista conectado el 'use View\VistaBus;' con el '@param VistaBus $vista'

    public function __construct(VistaBus $vista){
        $this -> vista = $vista;
    }

    public function demostrar(){
        $this -> vista -> mostrarTitulo("Paradas de ADSO municipales");

        $buses = array (
            new Bus("SHG67", 30, 5000),
            new Bus("A10MN19", 35, 5500),
            new Bus("D8A4M", 14, 2000)
        ); //array de los datos que le ingresamos y como es array tiene sus indicies o posiciones iniciando en 0
        
        $buses[0] -> subirPasajeros(15);
        $buses[0] -> subirPasajeros(10);
        $buses[0] -> bajarPasajeros(7);

        $buses[1] -> subirPasajeros(12);
        $buses[1] -> subirPasajeros(20);
        $buses[1] -> bajarPasajeros(7);

        $buses[2] -> subirPasajeros(8);
        $buses[2] -> subirPasajeros(5);
        $buses[2] -> bajarPasajeros(2);

        //Para referirnos a un bus en especifico le pasamos su posición/indice de ubicación para llamar los métodos que creamos dentro del modelo

        $this -> vista -> separador();

        foreach($buses as $bus){
            $this -> vista -> mostrarBus($bus);
        } //recorremos los datos por medio de un foreach para mostrar la info del modelo que le creamos a Bus

        $this -> vista -> separador();
    }
}