<?php
// Template: Notificación de Reversa de Pago
// Color Principal: Azul Cobalto (#1e40af)

$auxId = $valuesol->id ?? 'N/A';
$auxMonto = number_format($valuesol->monto ?? 0, 0, ',', '.');
$auxMotivo = $datos["motivo"] ?? 'No especificado';
$auxMetodo = ($datos["metodo_aplicacion"] == "2") ? "Saldo a Favor (Crédito Proveedor)" : "Devolución Directa (Cashback)";
$auxMetodoColor = ($datos["metodo_aplicacion"] == "2") ? "#1e40af" : "#059669";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .header { background-color: #1e40af; color: white; padding: 30px 20px; text-align: center; }
        .content { padding: 30px; background-color: #ffffff; }
        .footer { background-color: #f9fafb; color: #6b7280; padding: 20px; text-align: center; font-size: 12px; }
        .badge { display: inline-block; padding: 6px 12px; border-radius: 9999px; font-size: 14px; font-weight: 600; color: white; margin-bottom: 20px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; background: #f3f4f6; padding: 20px; border-radius: 8px; }
        .info-item { margin-bottom: 10px; }
        .label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; font-weight: bold; }
        .value { font-size: 16px; color: #111827; font-weight: 500; }
        .motivo-box { border-left: 4px solid #1e40af; background: #eff6ff; padding: 15px; margin-top: 20px; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">Aviso de Ajuste / Reversa</h1>
            <p style="margin:5px 0 0; opacity: 0.9;">Gestión de Fondos Intermediada</p>
        </div>
        <div class="content">
            <div style="text-align: center;">
                <span class="badge" style="background-color: <?php echo $auxMetodoColor; ?>;">
                    <?php echo strtoupper($auxMetodo); ?>
                </span>
            </div>
            
            <p>Estimado Cliente,</p>
            <p>Le informamos que se ha procesado una <strong>Reversa de Pago</strong> asociada a la siguiente operación:</p>

            <div class="info-grid">
                <div class="info-item">
                    <div class="label">ID Solicitud</div>
                    <div class="value">#<?php echo $auxId; ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Monto Reversado</div>
                    <div class="value" style="color: #1e40af;">$<?php echo $auxMonto; ?></div>
                </div>
                <div class="info-item">
                    <div class="label">OT Referencia</div>
                    <div class="value"><?php echo $valuesol->ot ?? 'N/A'; ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Booking</div>
                    <div class="value"><?php echo $valuesol->booking ?? 'N/A'; ?></div>
                </div>
            </div>

            <div class="motivo-box">
                <strong>Motivo:</strong> <?php echo $auxMotivo; ?>
            </div>

            <p style="margin-top: 25px; font-size: 14px;">
                <?php if($datos["metodo_aplicacion"] == "2"): ?>
                    Este monto ha sido registrado como un <strong>Saldo a Favor</strong> con el proveedor <strong><?php echo $valuesol->nombreproveedor; ?></strong> y será aplicado automáticamente en su próxima facturación.
                <?php else: ?>
                    Este monto será gestionado como una <strong>Devolución Directa</strong> a su cuenta bancaria registrada.
                <?php endif; ?>
            </p>

            <p style="color: #6b7280; font-size: 13px; border-top: 1px solid #eee; pt-15px; margin-top: 20px;">
                Si tiene dudas sobre este ajuste, por favor contacte al departamento de Tesorería.
            </p>
        </div>
        <div class="footer">
            &copy; <?php echo date('Y'); ?> MIH System - Gestión Operativa y Financiera
        </div>
    </div>
</body>
</html>
