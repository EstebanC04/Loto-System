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

            if (!$result) {
                return false; // El usuario no existe
            }

            // Obtener los datos de la persona asociada al usuario
            $personaData = Persona::getById($conn, $result['idPersona']);

            // Combinar los datos del usuario y la persona en un solo array
            $userData = array_merge($result, $personaData);

            return $userData;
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

    public static function insertUsuario($conn, $usuario) {
        try {
            $sql = "INSERT INTO usuario (idPersona, correo, usuario, contrasena, fechaCreacion, fechaModificacion, idRol, idEstado, idTipoUsuario)
                    VALUES (:idPersona, :correo, :usuario, :contrasena, :fechaCreacion, :fechaModificacion, :idRol, :idEstado, :idTipoUsuario)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $usuario->idPersona);
            $stmt->bindParam(':correo', $usuario->correo);
            $stmt->bindParam(':usuario', $usuario->usuario);
            $stmt->bindParam(':contrasena', $usuario->contrasena);
            $stmt->bindParam(':fechaCreacion', $usuario->fechaCreacion);
            $stmt->bindParam(':fechaModificacion', $usuario->fechaModificacion);
            $stmt->bindParam(':idRol', $usuario->idRol);
            $stmt->bindParam(':idEstado', $usuario->idEstado);
            $stmt->bindParam(':idTipoUsuario', $usuario->idTipoUsuario);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al insertar el usuario: " . $e->getMessage();
            return false;
        }
    }

    public static function isCorreoRegistrado($conn, $correo) {
        try {
            $sql = "SELECT * FROM usuario WHERE UPPER(correo) = :correo";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':correo', $correo);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result !== false); // Retorna verdadero si encuentra un usuario con ese correo
        } catch (PDOException $e) {
            echo "Error al verificar si el correo está registrado: " . $e->getMessage();
            return false;
        }  
    }

    public static function isUsuarioRegistrado($conn, $usuario) {
        try {
            // Convertir el usuario a mayúsculas
            $usuarioUpper = strtoupper($usuario);

            $sql = "SELECT * FROM usuario WHERE UPPER(usuario) = :usuario";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':usuario', $usuarioUpper);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result !== false); // Retorna verdadero si encuentra un usuario con ese nombre de usuario
        } catch (PDOException $e) {
            echo "Error al verificar si el usuario está registrado: " . $e->getMessage();
            return false;
        }  
    }
 
    public static function getById($conn, $idPersona) {
        try {
            $sql = "SELECT p.*, u.usuario 
                    FROM persona p
                    INNER JOIN usuario u ON p.idPersona = u.idPersona
                    WHERE p.idPersona = :idPersona";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $idPersona);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            error_log("Error al obtener la persona por ID: " . $e->getMessage());
            return false;
        }
    }
    
     public static function updateUsuario($conn, $usuario) {
        $sql = "UPDATE usuario SET correo = :correo, usuario = :usuario, fechaModificacion = :fechaModificacion WHERE idPersona = :idPersona";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':correo', $usuario->correo);
        $stmt->bindParam(':usuario', $usuario->usuario);
        $stmt->bindParam(':fechaModificacion', $usuario->fechaModificacion);
        $stmt->bindParam(':idPersona', $usuario->idPersona);
        $stmt->execute();
    }

    // Añade el método updateContrasena si es necesario
    public static function updateContrasena($conn, $usuario) {
        $sql = "UPDATE usuario SET contrasena = :contrasena, fechaModificacion = :fechaModificacion WHERE idPersona = :idPersona";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':contrasena', $usuario->contrasena);
        $stmt->bindParam(':fechaModificacion', $usuario->fechaModificacion);
        $stmt->bindParam(':idPersona', $usuario->idPersona);
        $stmt->execute();
    }
    
     public static function getUsuarioById($conn, $idPersona) {
        try {
            $sql = "SELECT * FROM usuario WHERE idPersona = :idPersona";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $idPersona);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el usuario por ID de persona: " . $e->getMessage();
            return false;
        }
    }
    
    public static function getRolById($conn, $idUsuario) {
        try {
            $sql = "SELECT r.rol AS nombreRol
                    FROM usuario u
                    INNER JOIN rol r ON u.idRol = r.idRol
                    WHERE u.idUsuario = :idUsuario";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idUsuario', $idUsuario);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el rol del usuario: " . $e->getMessage();
            return false;
        }
    }

    public static function getAll($conn) {
        try {
            $sql = "SELECT  u.idUsuario,
                            u.idPersona, 
                            CONCAT (p.primNombre,' ',p.primApellido) AS nombre, 
                            u.correo, 
                            p.celular, 
                            e.estado, 
                            u.fechaCreacion, 
                            u.fechaModificacion, 
                            r.rol,
                            u.idRol,
                            u.idEstado
                  FROM usuario u
                  INNER JOIN persona p ON u.idPersona = p.idPersona
                  INNER JOIN rol r ON u.idRol = r.idRol
                  INNER JOIN estado e ON u.idEstado = e.idEstado";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener todos los usuarios: " . $e->getMessage();
            return false;
        }
    }
}



