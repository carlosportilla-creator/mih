<?php
$aux_cuerpo = '<!DOCTYPE html>
<html> 
<head>
  <title>Aviso de DUS Pendientes por Legalizar</title>
  <!--[if gte mso 9]>
  <xml>
    <o:OfficeDocumentSettings>
      <o:AllowPNG/>
      <o:PixelsPerInch>96</o:PixelsPerInch>
    </o:OfficeDocumentSettings>
  </xml>
  <![endif]-->
</head>

<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#646464;">
  <!-- Header de Prueba if enabled -->
  ' . ((isset($datos['is_test']) && $datos['is_test']) ? '<div style="background-color:#d9534f; color:white; padding:15px; text-align:center; font-weight:bold; font-size:18px; margin-bottom:20px;">ESTE ES UN CORREO DE PRUEBA (SOLO ADMINISTRACIÓN)</div>' : '') . '
  <!-- Contenedor principal con ancho fijo -->
  <table width="750" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:750px; width:100%;">
    <!-- Header con tablas anidadas -->
    <tr>
      <td style="border-bottom:3px solid #f59d27; padding:15px 0;">
        <table border="0" cellspacing="0" cellpadding="0" width="100%">
          <tr>
            <td width="60" valign="middle" style="padding-right:15px;">
              <img src="' . EMAIL_LOGO_URL . '" alt="Logo de la Empresa" width="60" height="60" style="display:block; width:60px; height:auto;">
            </td>
            <td valign="middle">
              <p style="margin:0; font-size:14px; line-height:1.4; font-weight:bold; color:#646464;">Aviso de DUS Pendientes por Legalizar</p>
              <p style="margin:5px 0 0 0; font-size:13px; line-height:1.4; color:#f59d27;">AGENCIA DE EMBARQUES MIH</p>
              <p style="margin:5px 0 0 0; font-size:12px; line-height:1.4; color:#999;">' . date("d-m-Y H:i:s") . '</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Contenido principal -->
    <tr>
      <td style="padding:15px; border:1px solid #ccc; margin-top:20px;">
        <p style="font-size:14px; color:#646464; margin-top:0;">Estimado Equipo,</p>
        <p style="font-size:13px; color:#646464; line-height:1.4; margin-bottom:15px;">
          Se ha generado un reporte de alerta con las <strong>Declaraciones Únicas de Salida (DUS)</strong> que se encuentran pendientes de legalización con plazo <strong>vencido o próximo a vencer (10 días o menos)</strong>:
        </p>

        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:12px; color:#646464;">
          <thead>
            <tr style="background-color:#f9f9f9;">
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">DUS</th>
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Cliente</th>
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">OT</th>
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Nº Instructivo</th>
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Prórroga</th>
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">F. Aceptación</th>
              <th style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Plazo Restante</th>
            </tr>
          </thead>
          <tbody>
            ' . $auxFilas . '
          </tbody>
        </table>

        <p style="font-size:13px; color:#646464; line-height:1.4; margin-bottom:0; margin-top:15px; font-weight: bold;">
          Por favor, proceda con las gestiones de legalización o solicitud de prórroga correspondientes en la plataforma para evitar vencimientos regulatorios.
        </p>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="padding-top:20px;">
        <p style="font-size:12px; text-align:left; color:#73a331; font-weight:bold; margin:0 0 10px 0;">Por favor, no imprimas este correo si no es necesario. Piensa en el medio ambiente</p>
        <p style="color:grey; font-size:10px; margin:0 0 10px 0; line-height:1.2; text-align:left; border-bottom:1px solid #ccc; padding-bottom:8px;">
          <strong>AVISO LEGAL:</strong> La presente información se envía únicamente a la persona a la que va dirigida
          y puede contener información de carácter confidencial o privilegiada. Cualquier modificación, retransmisión,
          difusión u otro uso de esta información por personas o entidades distintas a la persona a la que va dirigida
          está prohibida. Si usted lo ha recibido por error, por favor contacte con el remitente y borre el mensaje de
          cualquier ordenador. <strong>Agencia de Embarques MIH</strong>, no asume ninguna responsabilidad derivada
          del hecho de que terceras personas puedan llegar a conocer el contenido de este mensaje durante su
          transmisión.
        </p>
      </td>
    </tr>
  </table>
</body>
</html>';
