<?php
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $company_name = $_POST['company_name'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    
    $quotation_date = $_POST['quotation_date'];
    $formatted_date = date('d M, Y', strtotime($quotation_date));
    
    $client_name = $_POST['client_name'];
    $project_name = $_POST['project_name'];
    
    $descriptions = $_POST['description'];
    $custom_descriptions = isset($_POST['custom_description']) ? $_POST['custom_description'] : [];
    $materials_array = isset($_POST['materials']) ? $_POST['materials'] : [];
    $custom_materials_array = isset($_POST['custom_materials']) ? $_POST['custom_materials'] : [];
    $dimensions = $_POST['dimensions'];
    $dimension_types = $_POST['dimension_type'];
    $areas = $_POST['area'];
    $rates = $_POST['rate'];
    $amounts = $_POST['amount'];
    
    $subtotal = $_POST['subtotal'];
    $include_gst = isset($_POST['include_gst']) && $_POST['include_gst'] === 'yes';
    $cgst = $include_gst ? $_POST['cgst'] : '';
    $sgst = $include_gst ? $_POST['sgst'] : '';
    $grand_total = $_POST['grand_total'];
    
    $notes = isset($_POST['notes']) ? $_POST['notes'] : [];

    // Convert logo to base64
    $logoPath = 'logo.jpg';
    $logoData = '';
    if (file_exists($logoPath)) {
        $logoData = base64_encode(file_get_contents($logoPath));
        $logoSrc = 'data:image/jpeg;base64,' . $logoData;
    } else {
        $logoSrc = '';
    }

    $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: "Arial", sans-serif; margin: 0; padding: 20px; color: #222; background: #fff; }
            
            .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 3px solid #2c5f8d; }
            .header-left { display: flex; align-items: center; gap: 15px; }
            .company-logo { width: 80px; height: 80px; object-fit: contain; }
            .company-info-section { flex: 1; }
            .company-name { font-size: 24px; font-weight: bold; color: #2c5f8d; margin-bottom: 3px; }
            .company-tagline { font-size: 11px; color: #666; font-style: italic; margin-bottom: 6px; }
            .contact-info { font-size: 9px; line-height: 1.6; color: #555; }
            .contact-info strong { color: #000; }
            .date-box { text-align: right; font-size: 10px; padding: 8px 12px; background: #f0f8ff; border-radius: 4px; border: 1px solid #2c5f8d; }
            .date-box strong { color: #2c5f8d; }
            
            .quotation-title { text-align: center; font-size: 20px; font-weight: bold; margin: 15px 0; text-transform: uppercase; color: #2c5f8d; letter-spacing: 2px; }
            
            .client-box { margin: 12px 0; padding: 12px 15px; background: #f8f9fa; border-left: 4px solid #2c5f8d; }
            .client-box h3 { color: #2c5f8d; font-size: 11px; margin-bottom: 6px; font-weight: 600; text-transform: uppercase; }
            .client-box p { margin: 4px 0; font-size: 10px; color: #333; }
            .client-box strong { color: #000; font-weight: 600; }
            
            table { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 9px; }
            table thead { background: #2c5f8d; }
            table th { color: white; border: 1px solid #1e4d6e; padding: 8px 4px; text-align: center; font-size: 9px; font-weight: 600; }
            table td { border: 1px solid #ccc; padding: 6px 4px; vertical-align: middle; text-align: center; }
            table tbody tr:nth-child(4n+1), table tbody tr:nth-child(4n+2) { background-color: #fafafa; }
            table tbody tr:nth-child(4n+3), table tbody tr:nth-child(4n+4) { background-color: #fff; }
            
            .row-number { font-weight: bold; color: #2c5f8d; font-size: 10px; }
            .description-cell { text-align: left; font-weight: 600; color: #000; font-size: 10px; padding-left: 6px !important; }
            .materials-cell { font-size: 8px; line-height: 1.4; color: #555; text-align: left; padding-left: 6px !important; }
            .type-plane { display: inline-block; padding: 2px 6px; background: #e3f2fd; color: #1976d2; border-radius: 3px; font-size: 8px; font-weight: 600; }
            .type-running { display: inline-block; padding: 2px 6px; background: #fff3e0; color: #f57c00; border-radius: 3px; font-size: 8px; font-weight: 600; }
            
            .totals-box { margin: 15px 0; padding: 12px 15px; background: #f0f8ff; border-radius: 4px; border: 1px solid #2196F3; }
            .total-line { display: flex; justify-content: space-between; margin: 6px 0; font-size: 11px; font-weight: 600; color: #333; }
            .total-line.subtotal { color: #1976d2; font-size: 12px; }
            .total-line.grand { color: #2c5f8d; font-size: 14px; border-top: 2px solid #2c5f8d; padding-top: 8px; margin-top: 8px; }
            
            .gst-box { margin: 12px 0; padding: 10px 15px; background: #fff9e6; border-radius: 4px; border: 1px solid #ffa726; }
            .gst-box h4 { color: #e65100; font-size: 10px; margin-bottom: 6px; font-weight: 600; }
            .gst-line { display: flex; justify-content: space-between; margin: 5px 0; font-size: 10px; font-weight: 500; }
            
            .notes-box { margin-top: 20px; padding: 12px 15px; background: #fffbf0; border-left: 4px solid #ff9800; }
            .notes-box h3 { font-size: 11px; margin-bottom: 8px; font-weight: 600; color: #e65100; text-transform: uppercase; }
            .note-line { font-size: 9px; margin: 5px 0; padding-left: 12px; line-height: 1.5; color: #555; position: relative; }
            .note-line:before { content: "•"; position: absolute; left: 0; color: #ff9800; font-weight: bold; }
            
            .footer { margin-top: 25px; padding-top: 10px; border-top: 1px solid #ddd; text-align: center; font-size: 8px; color: #999; }
        </style></head><body>';

    // Header with Logo
    $html .= '<div class="header">';
    $html .= '<div class="header-left">';
    if ($logoSrc) {
        $html .= '<img src="' . $logoSrc . '" alt="Logo" class="company-logo">';
    }
    $html .= '<div class="company-info-section">';
    $html .= '<div class="company-name">' . htmlspecialchars($company_name) . '</div>';
    $html .= '<div class="company-tagline">Feel The Place</div>';
    $html .= '<div class="contact-info">';
    $html .= '<strong>Address:</strong> ' . htmlspecialchars($address) . '<br>';
    $html .= '<strong>Mobile:</strong> ' . htmlspecialchars($mobile) . '<br>';
    $html .= '<strong>Email:</strong> ' . htmlspecialchars($email);
    $html .= '</div></div></div>';
    $html .= '<div class="date-box"><strong>Date:</strong> ' . $formatted_date . '</div>';
    $html .= '</div>';

    $html .= '<div class="quotation-title">QUOTATION</div>';
    
    // Client Details
    $html .= '<div class="client-box">';
    $html .= '<h3>Bill To</h3>';
    $html .= '<p><strong>Client:</strong> ' . htmlspecialchars($client_name) . '</p>';
    $html .= '<p><strong>Project:</strong> ' . htmlspecialchars($project_name) . '</p>';
    $html .= '</div>';

    // Table
    $html .= '<table><thead><tr>';
    $html .= '<th style="width: 5%;">Sr.No</th>';
    $html .= '<th style="width: 14%;">Description</th>';
    $html .= '<th style="width: 16%;">Materials</th>';
    $html .= '<th style="width: 12%;">Dimensions</th>';
    $html .= '<th style="width: 7%;">Type</th>';
    $html .= '<th style="width: 9%;">Area<br>(sq.ft)</th>';
    $html .= '<th style="width: 10%;">Rate<br>(per sq.ft)</th>';
    $html .= '<th style="width: 11%;">Amount<br>(₹)</th>';
    $html .= '</tr></thead><tbody>';

    // Process materials - get all material keys to properly map them
    $materialKeys = array_keys($materials_array);
    $materialKeyIndex = 0;
    
    $rowNum = 1;
    for ($i = 0; $i < count($descriptions); $i++) {
        $description = $descriptions[$i];
        $isPlane = $dimension_types[$i] === 'plane';
        
        // Handle custom description
        if ($description === 'custom' && !empty($custom_descriptions[$i])) {
            $description = $custom_descriptions[$i];
        }
        
        // Get materials for this item group (only when we're at a plane row)
        $materials_list = '';
        if ($isPlane && $materialKeyIndex < count($materialKeys)) {
            $currentMaterialKey = $materialKeys[$materialKeyIndex];
            
            if (isset($materials_array[$currentMaterialKey]) && is_array($materials_array[$currentMaterialKey])) {
                $row_materials = array();
                foreach ($materials_array[$currentMaterialKey] as $mat_index => $mat_value) {
                    if ($mat_value === 'custom' && isset($custom_materials_array[$currentMaterialKey][$mat_index]) && !empty($custom_materials_array[$currentMaterialKey][$mat_index])) {
                        $row_materials[] = htmlspecialchars($custom_materials_array[$currentMaterialKey][$mat_index]);
                    } elseif (!empty($mat_value) && $mat_value !== 'custom') {
                        $row_materials[] = htmlspecialchars($mat_value);
                    }
                }
                $materials_list = implode(', ', $row_materials);
            }
            $materialKeyIndex++;
        }
        
        $typeClass = $isPlane ? 'type-plane' : 'type-running';
        $typeLabel = $isPlane ? 'Plane' : 'Running';
        
        $html .= '<tr>';
        
        // Add row number, description, and materials only for plane rows (with rowspan=2)
        if ($isPlane) {
            $html .= '<td class="row-number" rowspan="2">' . $rowNum . '</td>';
            $html .= '<td class="description-cell" rowspan="2">' . htmlspecialchars($description) . '</td>';
            $html .= '<td class="materials-cell" rowspan="2">' . ($materials_list ? $materials_list : '—') . '</td>';
            $rowNum++;
        }
        
        $html .= '<td>' . htmlspecialchars($dimensions[$i]) . '</td>';
        $html .= '<td><span class="' . $typeClass . '">' . $typeLabel . '</span></td>';
        $html .= '<td><strong>' . htmlspecialchars($areas[$i]) . '</strong></td>';
        $html .= '<td>₹ ' . htmlspecialchars($rates[$i]) . '</td>';
        $html .= '<td><strong>' . htmlspecialchars($amounts[$i]) . '</strong></td>';
        $html .= '</tr>';
    }

    $html .= '</tbody></table>';
    
    // Totals
    $html .= '<div class="totals-box">';
    $html .= '<div class="total-line subtotal"><span>Subtotal:</span><span>' . htmlspecialchars($subtotal) . '</span></div>';

    if ($include_gst) {
        $html .= '</div><div class="gst-box">';
        $html .= '<h4>GST Breakdown (18%)</h4>';
        $html .= '<div class="gst-line"><span>CGST (9%):</span><span>' . htmlspecialchars($cgst) . '</span></div>';
        $html .= '<div class="gst-line"><span>SGST (9%):</span><span>' . htmlspecialchars($sgst) . '</span></div>';
        $html .= '</div><div class="totals-box">';
    }

    $html .= '<div class="total-line grand"><span>Grand Total:</span><span>' . htmlspecialchars($grand_total) . '</span></div>';
    $html .= '</div>';

    // Terms & Conditions
    if (!empty($notes) && !empty(array_filter($notes))) {
        $html .= '<div class="notes-box">';
        $html .= '<h3>Terms & Conditions</h3>';
        foreach ($notes as $note) {
            if (!empty(trim($note))) {
                $html .= '<div class="note-line">' . htmlspecialchars($note) . '</div>';
            }
        }
        $html .= '</div>';
    }

    $html .= '<div class="footer">Thank you for your business!</div>';
    
    $html .= '</body></html>';

    // Generate PDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isPhpEnabled', true);
    $options->set('defaultFont', 'Arial');
    $options->set('isRemoteEnabled', true);
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $filename = "Quotation_" . preg_replace('/[^A-Za-z0-9_\-]/', '_', $client_name) . "_" . date('Ymd') . ".pdf";
    $dompdf->stream($filename, array("Attachment" => true));
    exit;
}
?>
