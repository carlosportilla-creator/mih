<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background-color: #17a2b8;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .content {
            padding: 30px;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .info-table th,
        .info-table td {
            padding: 10px;
            border: 1px solid #eee;
            text-align: left;
        }

        .info-table th {
            background-color: #f4f4f4;
            width: 30%;
        }

        .highlight {
            color: #17a2b8;
            font-weight: bold;
        }

        .change-box {
            background-color: #e9f7f9;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin: 20px 0;
        }

        .label-old {
            color: #888;
            font-size: 11px;
            text-transform: uppercase;
        }

        .label-new {
            color: #17a2b8;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>AVISO DE CAMBIO DE NAVE / ROLEO</h2>
        </div>
        <div class="content">
            <p>Estimados,</p>
            <p>Informamos que se ha realizado un <strong>Roleo de Instructivo</strong> (Cambio de Nave/OT) para la siguiente operación:</p>

            <table class="info-table">
                <tr>
                    <th>ID Instructivo</th>
                    <td><span class="highlight"><?php echo $auxId; ?></span></td>
                </tr>
                <tr>
                    <th>Cliente/Exportador:</th>
                    <td><?php echo $auxCliente; ?> | <?php echo $auxrutcliente; ?></td>
                </tr>
            </table>

            <div class="change-box">
                <h4 style="margin-top: 0;">Detalles del Cambio:</h4>

                <table style="width: 100%;">
                    <tr>
                        <td style="width: 50%; vertical-align: top;">
                            <div class="label-old">Información Anterior</div>
                            <strong>OT:</strong> <?php echo $auxOtOrigen; ?><br>
                            <strong>Nave:</strong> <?php echo $auxNaveOrigen; ?><br>
                            <strong>Manif:</strong> <?php echo $auxManifOrigen; ?>
                        </td>
                        <td style="width: 50%; vertical-align: top; border-left: 1px solid #ccc; padding-left: 15px;">
                            <div class="label-new">Nueva Información</div>
                            <strong>OT:</strong> <?php echo $auxOtDestino; ?><br>
                            <strong>Nave:</strong> <?php echo $auxNaveDestino; ?><br>
                            <strong>Manif:</strong> <?php echo $auxManifDestino; ?>
                        </td>
                    </tr>
                </table>
            </div>

            <p style="font-size: 13px; color: #555;">
                Este cambio ha sido actualizado automáticamente en el sistema y en los documentos de transporte asociados.
            </p>
        </div>
        <div class="footer">
            <p>Este es un mensaje automático enviado por <strong>MIHSystem</strong>.<br>
                No responda a este correo.</p>
        </div>
    </div>
</body>

</html>