<?php
class Usuario {
    public $idUsuario;
    public $idPersona; // Relación con Persona
    public $correo;
    public $usuario;
    public $contrasena;
    public $fechaCreacion;
    public $fechaModificacion;
    public $idRol; // Relación con Rol
    public $idEstado; // Relación con Estado
    public $idTipoUsuario; // Relación con TipoUsuario
    
    
    
    // Método para obtener un usuario por su nombre de usuario
    public static function getByUsuario($conn, $usuario) {
        try {
            $sql = "SELECT * FROM usuario WHERE usuario = :usuario";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':usuario', $usuario);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result; // Retorna el resultado de la consulta
        } catch (PDOException $e) {
            echo "Error al obtener el usuario por nombre de usuario: " . $e->getMessage();
            return false;
        }
    }    
    // Método para verificar las credenciales del usuario
    public static function verificarCredenciales($conn, $usuario, $contrasena) {
        try {
            $usuarioData = self::getByUsuario($conn, $usuario); // Llamar al método getByUsuario correctamente

            if (!$usuarioData) {
                return false; // El usuario no existe
            }

            if (!password_verify($contrasena, $usuarioData['contrasena'])) {
                return false; // La contraseña no coincide
            }

            // La identificación o el nombre de usuario y la contraseña son correctos
            return $usuarioData;

        } catch (PDOException $e) {
            echo "Error al verificar las credenciales: " . $e->getMessage();
            return false;
        }
    }
}
