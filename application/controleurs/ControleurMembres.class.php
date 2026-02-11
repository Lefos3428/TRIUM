<?php

Class ControleurMembres{

    public function __construct() {
        require_once Chemins::MODELES . 'gestion_membre.class.php';
    }

    public function afficherLesMembres(){
        return GestionMembre::afficherMembres();
    }
}