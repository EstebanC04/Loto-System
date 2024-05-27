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
    
     public static function isDocumentoRegistrado($conn, $documento) {
        try {
            $sql = "SELECT * FROM persona WHERE docPersona = :docPersona";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':docPersona', $documento);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result !== false; // Retorna verdadero si encuentra una persona con ese documento
        } catch (PDOException $e) {
            echo "Error al verificar si el documento está registrado: " . $e->getMessage();
            return false;
        }
    }

    public static function isCelularRegistrado($conn, $celular) {
        try {
            $sql = "SELECT * FROM persona WHERE celular = :celular";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':celular', $celular);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result !== false; // Retorna verdadero si encuentra una persona con ese celular
        } catch (PDOException $e) {
            echo "Error al verificar si el celular está registrado: " . $e->getMessage();
            return false;
        }
    }
    
    public static function getById($conn, $idPersona) {
        try {
            $sql = "SELECT p.*, u.* 
                FROM persona p
                INNER JOIN usuario u ON p.idPersona = u.idPersona
                WHERE p.idPersona = :idPersona";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $idPersona);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener la persona por ID: " . $e->getMessage();
        }
    }
    
     public static function updatePersona($conn, $persona) {
        try {
            $sql = "UPDATE persona 
                    SET idTipoDoc = :idTipoDoc, docPersona = :docPersona, 
                        idTipoPersona = :idTipoPersona, primNombre = :primNombre, 
                        secNombre = :secNombre, primApellido = :primApellido, 
                        secApellido = :secApellido, celular = :celular, 
                        idGenero = :idGenero
                    WHERE idPersona = :idPersona";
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
            $stmt->bindParam(':idPersona', $persona->idPersona);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al actualizar la persona: " . $e->getMessage();
            return false;
        }
    }
}
