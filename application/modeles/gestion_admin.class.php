<?php
require_once 'ModelePDO.class.php';
//require_once '../../configs/mysql_config.class.php';
class GestionAdmin extends ModelePDO {
    
    public static function isAdminOK($login, $passe) {
        self::seConnecter();

        self::$requete = "SELECT * FROM utilisateur where login=:login and passe=:passe;";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('login', $login);
        self::$pdoStResults->bindValue('passe', sha1($passe));
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();

        self::$pdoStResults->closeCursor();

        if ((self::$resultat != null) and (self::$resultat->isAdmin)) {
            return true;
        } else {
            return false;
        }
    }
}