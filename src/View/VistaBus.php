<?php

namespace View;
use Model\Bus;

class VistaBus {
    /**
     * @param Bus $bus
     */ 
    /*Parámetro para llamar o usar dentro de una función, es como decirle a php que se prepare para usar $bus por medio del modelo Bus
    para mostrar correctamente la información; */

    public function mostrarBus(Bus $bus){
        echo $bus -> mostrarInfo() . "<br>";
    }

    public function separador(){
        echo str_repeat("-", 60) . "<br>"; //separador creado al gusto 
    }

    /**
     * @param string $titulo
     */

    public function mostrarTitulo($titulo){
        echo "<br>" . "==={$titulo}===" . "<br>"; //titulo creado al gusto para integrar e ingresar dentro del controller
    }
}