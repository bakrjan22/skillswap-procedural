<?php
require_once __DIR__ . './database.php';

class utilisateur {

    private int $id;
    private string $nom;
    private string $email;
    private string $motDePasse;
    private string $role;
    private string $dateInscription;

    public function __construct(int $id,string $nom,string $email,string $motDePasse,string $role,string $dateInscription){
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
        $this->dateInscription = $dateInscription;
    }

    public function get_id():int{
        return $this->id;
    }
    public function get_nom():string{
        return $this->nom;
    }
    public function set_nom(string $nom):void{
        if(trim($nom)){
            $this->nom = $nom;
        }
    }


}


?>