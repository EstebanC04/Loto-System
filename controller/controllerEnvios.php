<?php
require_once 'conexion.php'; // Asegúrate de tener tu conexión configurada aquí
require_once 'Direccion.php';
require_once 'EstadoEnvio.php';
require_once 'Envio.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

$envio = new Envio($conn);

switch ($action) {
    case 'getFilteredEnvios':
        $envios = $envio->getAllEnvios();
        echo json_encode($envios);
        break;
    case 'getEnvio':
        $idEnvio = isset($_GET['idEnvio']) ? intval($_GET['idEnvio']) : 0;
        $envioData = $envio->getEnvioById($idEnvio);
        echo json_encode($envioData);
        break;
    case 'updateEnvio':
        $idEnvio = isset($_POST['idEnvio']) ? intval($_POST['idEnvio']) : 0;
        $idEstadoEnvio = isset($_POST['idEstadoEnvio']) ? intval($_POST['idEstadoEnvio']) : 0;
        $result = $envio->updateEnvio($idEnvio, $idEstadoEnvio);
        echo json_encode(['success' => $result]);
        break;
    case 'getEstados':
        $estados = $envio->getEstados();
        echo json_encode($estados);
        break;
    default:
        echo json_encode(['error' => 'Acción no reconocida']);
        break;
}
