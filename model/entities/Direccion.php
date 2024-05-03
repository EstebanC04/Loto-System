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
}
