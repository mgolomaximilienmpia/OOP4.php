<?php

class car{
    private $num_telaio;
    protected function setCarTelaio($string){
        return $this->num_telaio = $string;

    }

    protected function getCarTelaio(){

        return $this->num_telaio;
        
    }
}

class fiat extends car{
    protected $licence;
    protected $name;


    public function __construct($targa, $nome){

        $this->licence =$targa;
        $this->name =$nome;


    }

    public function setMycarTelaio($string){
        return $this->setCarTelaio($string);
        
    }

    public function getmycarTelaio(){
    
         return $this->getCarTelaio();
        
        
    }

    public function printMessage(){
        echo " la mia macchina e $this->name con targa $this->licence e un numero di telaio"   . $this->getmycarTelaio() . "\n";
    }
}


$car=new fiat('12453125', 'punto');

$car->setMycarTelaio('2541287469');
$car->printMessage();










?>