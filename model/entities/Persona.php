<?php
class Persona {
    public $idPersona;
    public $idTipoDoc;
    public $docPersona; // Cambiado de 'identificacion' a 'docPersona'
    public $idTipoPersona;
    public $primNombre;
    public $secNombre;
    public $primApellido;
    public $secApellido;
    public $celular;
    public $idGenero;

    public static function getByIdentificacion($conn, $docPersona) {
        try {
            $sql = "SELECT * FROM persona WHERE docPersona = :docPersona"; // Cambiado de 'identificacion' a 'docPersona'
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':docPersona', $docPersona); // Cambiado de ':identificacion' a ':docPersona'
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener la persona por identificación: " . $e->getMessage();
        }
    }
        public static function insertPersona($conn, $persona) {
        try {
            $sql = "INSERT INTO persona (idTipoDoc, docPersona, idTipoPersona, primNombre, secNombre, primApellido, secApellido, celular, idGenero)
                    VALUES (:idTipoDoc, :docPersona, :idTipoPersona, :primNombre, :secNombre, :primApellido, :secApellido, :celular, :idGenero)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idTipoDoc', $persona->idTipoDoc);
            $stmt->bindParam(':docPersona', $persona->docPersona);
            $stmt->bindParam(':idTipoPersona', $persona->idTipoPersona);
            $stmt->bindParam(':primNombre', $persona->primNombre);
            $stmt->bindParam(':secNombre', $persona->secNombre);
            $stmt->bindParam(':primApellido', $persona->primApellido);
            $stmt->bindParam(':secApellido', $persona->secApellido);
            $stmt->bindParam(':celular', $persona->celular);
            $stmt->bindParam(':idGenero', $persona->idGenero);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al insertar la persona: " . $e->getMessage();
            return false;
        }
    }
    
    function isDocumentoRegistrado($conn, $documento) {
        $persona = Persona::getByIdentificacion($conn, $documento);
        return ($persona !== false);
    }
    
    function isCelularRegistrado($conn, $celular) {
        $persona = Persona::getByCelular($conn, $celular);
        return ($persona !== false);
    }


}
