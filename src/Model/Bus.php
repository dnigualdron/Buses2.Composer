<?php

namespace Model;

class Bus {
    private string $placa;
    private int $capacidadPasajeros;
    private float $precioPasaje; //Loa datos que le paso al constructor para que me ingrese el usuario.
    private int $pasajerosActuales = 0; //cuenta inicial 0
    private int $totalPasajeros = 0;  //Proceso para calcular el total de pasajero e inicia en 0

    public function __construct(string $placa, int $capacidadPasajeros, float $precioPasaje){
        $this -> placa = $placa;
        $this -> capacidadPasajeros = $capacidadPasajeros;
        $this -> precioPasaje = $precioPasaje;
        //prácticamente que la $placa que ingrese entre a $this->placa la propiedad que tenemos privada por seguridad;
    }

    public function getPlaca(){
        return $this -> placa; //mostrar/traer la placa
    }

    public function getCapacidadPasajeros(){
        return $this -> capacidadPasajeros; //mostrar/traer la capacidad de pasajeros
    }

    public function getPrecioPasaje(){
        return $this -> precioPasaje; //mostrar/traer el precio del pasaje
    }

    public function getPasajerosActuales(){
        return $this -> pasajerosActuales; //mostrar/traer los pasajeros actuales
    }

    public function getTotalPasajeros(){ 
        return $this -> totalPasajeros; //mostrar/traer el total de pasajeros
    }

    public function getDineroAcumulado(){
        return ($this -> totalPasajeros * $this -> precioPasaje); //mostrar/traer el dinero que se ha acumulado 
    }

    public function subirPasajeros(int $pasajeros):void {
        if ($pasajeros > 0 && ($this -> pasajerosActuales + $pasajeros) <= $this -> capacidadPasajeros){
            $this -> pasajerosActuales += $pasajeros;
            $this -> totalPasajeros += $pasajeros;
            /*El método subirPasajeros recibe una cantidad entera de personas y verifica dos condiciones: 
            que el número sea positivo y que, al sumarlos a los pasajeros actuales, no se supere la capacidad máxima del vehículo. 
            Si ambas se cumplen, actualiza tanto los pasajeros a bordo como el acumulado total histórico. */
        }
    }

    public function bajarPasajeros(int $pasajeros):void {
        if ($pasajeros > 0 && $pasajeros <= $this -> pasajerosActuales){
            $this -> pasajerosActuales -= $pasajeros;
        }/*Se valida por medio de la función que no se bajen más pasajeros de los que existen realmente por medio de un 
        número entero, si la condición se cumple le resta esa cantidad a los pasajeros actuales sin afectar el totalDePasajeros */
            
    }

    public function mostrarInfo(){
        return "Esta es la placa del bus: {$this -> placa} | Este es el precio del pasaje {$this -> precioPasaje} | Esta es su capacidad límite: {$this -> capacidadPasajeros} | Los pasajeros Totales son: {$this -> totalPasajeros} | Este es el dinero acumulado: {$this -> getDineroAcumulado()} ";
    } //Muestro la info el mensaje que quiero mostrar.
}