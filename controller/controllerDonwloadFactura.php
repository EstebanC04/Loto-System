<?php
require_once __DIR__ . '/../vendor/tcpdf/src/Tcpdf.php'; 
require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/entities/Factura.php';
require_once __DIR__ . '/../model/entities/Compra.php';
require_once __DIR__ . '/../model/entities/Envio.php';
require_once __DIR__ . '/../model/entities/EstadoEnvio.php';

use Com\Tecnick\Pdf\Tcpdf;

$idFactura = isset($_GET['idFactura']) ? $_GET['idFactura'] : 0;

try {
    $sql = "
        SELECT f.idFactura, f.fechaFactura, e.fechaEnvio, es.estadoEnvio, c.idCompra, c.idProducto, c.cantProducto, c.idTipoCompra
        FROM factura f
        JOIN envio e ON f.idEnvio = e.idEnvio
        JOIN estadoenvio es ON e.idEstadoEnvio = es.idEstadoEnvio
        JOIN compra c ON f.idFactura = c.idFactura
        WHERE f.idFactura = :idFactura
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idFactura', $idFactura);
    $stmt->execute();
    $facturaData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($facturaData) {
        $pdf = new Tcpdf();
        $pdf->AddPage();

        // Encabezado
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 15, 'Factura #'.$idFactura, 0, 1, 'C');

        // Datos de la factura
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 10, 'Fecha de Factura: ' . $facturaData[0]['fechaFactura'], 0, 1);
        $pdf->Cell(0, 10, 'Fecha de Envío: ' . $facturaData[0]['fechaEnvio'], 0, 1);
        $pdf->Cell(0, 10, 'Estado de Envío: ' . $facturaData[0]['estadoEnvio'], 0, 1);

        // Datos de las compras
        $pdf->Ln(10);
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 10, 'Detalles de la Compra:', 0, 1);

        $pdf->SetFont('helvetica', '', 12);
        $html = '<table border="1" cellspacing="3" cellpadding="4">';
        $html .= '<thead><tr><th>ID Compra</th><th>ID Producto</th><th>Cantidad</th><th>Tipo de Compra</th></tr></thead>';
        $html .= '<tbody>';
        foreach ($facturaData as $compra) {
            $html .= '<tr>';
            $html .= '<td>'.$compra['idCompra'].'</td>';
            $html .= '<td>'.$compra['idProducto'].'</td>';
            $html .= '<td>'.$compra['cantProducto'].'</td>';
            $html .= '<td>'.$compra['idTipoCompra'].'</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody>';
        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('factura_'.$idFactura.'.pdf', 'D');
    } else {
        echo "Factura no encontrada.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
