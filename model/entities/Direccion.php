<?php

class Direccion {
    public $idDireccion;
    public $idPersona; // Relación con Persona
    public $idTipoViaPcpal; // Relación con TipoVia
    public $numViaPcpal;
    public $idTipoViaSec; // Relación con TipoVia
    public $numViaSec;
    public $numCasa;
    public $idComplemento; // Relación con Complemento
    public $idBarrio; // Relación con Barrio
    
    // Método para insertar una nueva dirección
    public static function insertDireccion($conn, $direccion) {
        try {
            $sql = "INSERT INTO direccion (idPersona, idTipoViaPcpal, numViaPcpal, idTipoViaSec, numViaSec, numCasa, idComplemento, idBarrio)
                    VALUES (:idPersona, :idTipoViaPcpal, :numViaPcpal, :idTipoViaSec, :numViaSec, :numCasa, :idComplemento, :idBarrio)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $direccion->idPersona);
            $stmt->bindParam(':idTipoViaPcpal', $direccion->idTipoViaPcpal);
            $stmt->bindParam(':numViaPcpal', $direccion->numViaPcpal);
            $stmt->bindParam(':idTipoViaSec', $direccion->idTipoViaSec);
            $stmt->bindParam(':numViaSec', $direccion->numViaSec);
            $stmt->bindParam(':numCasa', $direccion->numCasa);
            $stmt->bindParam(':idComplemento', $direccion->idComplemento);
            $stmt->bindParam(':idBarrio', $direccion->idBarrio);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al insertar la dirección: " . $e->getMessage();
            return false;
        }
    }
    
      // Método para obtener la dirección completa del cliente
    public static function getDireccionCompleta($conn, $idPersona) {
        try {
            $sql = "SELECT tvp.abreviacion AS abreviacion_pcpal,
                           dv.numViaPcpal,
                           tvs.abreviacion AS abreviacion_sec,
                           dv.numViaSec,
                           dv.numCasa
                    FROM direccion AS dv
                    INNER JOIN tipoVia AS tvp ON dv.idTipoViaPcpal = tvp.idTipoVia
                    INNER JOIN tipoVia AS tvs ON dv.idTipoViaSec = tvs.idTipoVia
                    WHERE dv.idPersona = :idPersona";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $idPersona);
            $stmt->execute();
            $direccion = $stmt->fetch(PDO::FETCH_ASSOC);

            // Construir la dirección completa
            $direccionCompleta = $direccion['abreviacion_pcpal'] . ' ' . $direccion['numViaPcpal'] . ' # ' .$direccion['abreviacion_sec'] . ' ' . $direccion['numViaSec'] . '-' . $direccion['numCasa'];

            return $direccionCompleta;
        } catch (PDOException $e) {
            echo "Error al obtener la dirección completa del cliente: " . $e->getMessage();
            return false;
        }
    }
    
     public static function updateDireccion($conn, $direccion) {
        try {
            $sql = "UPDATE direccion 
                    SET idTipoViaPcpal = :idTipoViaPcpal, numViaPcpal = :numViaPcpal, 
                        idTipoViaSec = :idTipoViaSec, numViaSec = :numViaSec, 
                        numCasa = :numCasa, idComplemento = :idComplemento, 
                        idBarrio = :idBarrio
                    WHERE idDireccion = :idDireccion";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idTipoViaPcpal', $direccion->idTipoViaPcpal);
            $stmt->bindParam(':numViaPcpal', $direccion->numViaPcpal);
            $stmt->bindParam(':idTipoViaSec', $direccion->idTipoViaSec);
            $stmt->bindParam(':numViaSec', $direccion->numViaSec);
            $stmt->bindParam(':numCasa', $direccion->numCasa);
            $stmt->bindParam(':idComplemento', $direccion->idComplemento);
            $stmt->bindParam(':idBarrio', $direccion->idBarrio);
            $stmt->bindParam(':idDireccion', $direccion->idDireccion);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al actualizar la dirección: " . $e->getMessage();
            return false;
        }
    }
    public static function getDireccionByPersona($conn, $idPersona) {
        try {
            $sql = "SELECT * FROM direccion WHERE idPersona = :idPersona";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $idPersona);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener la dirección por ID de persona: " . $e->getMessage();
        }
    }

    
    
}