<?php

require_once 'public/libs/fpdf/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Clientes', 0, 1, 'C');
$pdf->Ln(5);


$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(52, 58, 64);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(15, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Nombre', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Apellido', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Telefono', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'CP', 1, 1, 'C', true);


$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);

foreach ($clientes as $c) {
    $pdf->Cell(15, 7, $c['Id_cliente'], 1, 0, 'C');
    $pdf->Cell(50, 7, $c['Nombre'], 1, 0, 'L');
    $pdf->Cell(50, 7, $c['Ap_paterno'], 1, 0, 'L');
    $pdf->Cell(40, 7, $c['Telefono'], 1, 0, 'C');
    $pdf->Cell(35, 7, $c['CP'], 1, 1, 'C');
}

$pdf->Output('I', 'clientes.pdf');
