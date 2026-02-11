<?php
require_once 'ModelePDO.class.php';
//require_once '../../configs/mysql_config.class.php';
Class GestionMembre extends ModelePDO {
    
    public static function getLesMembres() {
        return self::getLesTuples('membre');
    }
    
    public static function getMembresByChamp($nomChamp, $valeurChamp) {
        return self::getTuplesByChamp('membre', $nomChamp, $valeurChamp);
    }

    public static function ajouterMembre($nom) {
        self::seConnecter();

        self::$requete = "INSERT INTO membre (nomMembre) VALUES (:nom);";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nom', $nom);
        self::$pdoStResults->execute();

        self::$pdoStResults->closeCursor();
    }

    public static function supprimerMembreById($idMembre) {
        self::supprimerTupleByChamp('membre', 'idMembre', $idMembre);
    }

    public static function modifierMembreById($idMembre, $nom) {
        self::seConnecter();

        self::$requete = "UPDATE membre SET nomMembre = :nom WHERE idMembre = :idMembre;";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('nom', $nom);
        self::$pdoStResults->bindValue('idMembre', $idMembre);
        self::$pdoStResults->execute();

        self::$pdoStResults->closeCursor();
    }

    public static function afficherMembres(){
        self::seConnecter();
        self::$requete = "
            SELECT 
                m.nomMembre,
                GROUP_CONCAT(i.nomInstrument ORDER BY i.nomInstrument SEPARATOR ' & ') AS instruments
            FROM membre m
            LEFT JOIN jouer j ON m.idMembre = j.idMembre
            LEFT JOIN instrument i ON j.idInstrument = i.idInstrument
            GROUP BY m.idMembre, m.nomMembre
            ORDER BY 
                CASE 
                    WHEN m.nomMembre = 'Séb' THEN 2
                    WHEN m.nomMembre = 'Nico' THEN 3
                    ELSE 1
                END,
                m.nomMembre;
        ";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        $resultats = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();

        return $resultats;
    }
}