<?php
$aux_cuerpo = '<!DOCTYPE html>
<html>
<head>
  <title>AVISO ANULACIÓN SOLICITUD DE PAGO</title>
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
  <!-- Cabecera de Alerta de Anulación Crítica -->
  <div style="background-color:#b91d1d; color:white; padding:18px; text-align:center; font-weight:bold; font-size:22px; text-transform:uppercase; margin-bottom:10px; border-bottom:5px solid #8b1111;">
    ⚠️ SOLICITUD DE PAGO ANULADA ⚠️
  </div>

  <!-- Contenedor principal -->
  <table width="750" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:750px; width:100%;">
    <!-- Header -->
    <tr>
      <td style="border-bottom:3px solid #b91d1d; padding:15px 0;">
        <table border="0" cellspacing="0" cellpadding="0" width="100%">
          <tr>
            <td width="60" valign="middle" style="padding-right:15px;">
              <img src="' . EMAIL_LOGO_URL . '" alt="Logo de la Empresa" width="60" height="60" style="display:block; width:60px; height:auto;">
            </td>
            <td valign="middle">
              <p style="margin:0; font-size:14px; line-height:1.4;">Aviso Anulación Solicitud: <span style="color:#b91d1d; font-weight:bold;">#' . $auxId . '</span></p>
              <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">ESTADO: <span style="color:#b91d1d; font-weight:bold;">ANULADA / CANCELADA</span></p>
              <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">' . date('d-m-Y H:i') . '</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Mensaje de Anulación Explicativo -->
    <tr>
      <td style="padding:25px 20px; background-color:#fef2f2; border:1px solid #fecaca; margin-top:15px; color:#991b1b; font-size:15px; line-height:1.5;">
        <h2 style="margin:0 0 10px 0; font-size:18px;">INFORMACIÓN IMPORTANTE</h2>
        Se le notifica formalmente que la <strong>Solicitud de Pago #' . $auxId . '</strong> ha sido <strong>ANULADA</strong> en nuestro sistema. 
        Cualquier proceso de liquidación, transferencia o gestión administrativa vinculada a este registro queda sin efecto de forma inmediata.
      </td>
    </tr>

    <!-- Detalles Técnicos de la Solicitud -->
    <tr>
      <td style="padding:20px 0;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:13px; border:2px solid #b91d1d;">
          <tr>
            <td width="30%" style="padding:12px; border:1px solid #ccc; background-color:#f9f9f9; text-align:left; font-weight:bold;">ID SOLICITUD:</td>
            <td width="70%" style="padding:12px; border:1px solid #ccc; text-align:left; font-size:14px; font-weight:bold;">' . $auxId . '</td>
          </tr>
          <tr>
            <td style="padding:12px; border:1px solid #ccc; background-color:#f9f9f9; text-align:left; font-weight:bold;">CLIENTE:</td>
            <td style="padding:12px; border:1px solid #ccc; text-align:left;">' . $auxCliente . ' | ' . $auxRutCliente . '</td>
          </tr>
          <tr>
            <td style="padding:12px; border:1px solid #ccc; background-color:#f9f9f9; text-align:left; font-weight:bold;">PROVEEDOR:</td>
            <td style="padding:12px; border:1px solid #ccc; text-align:left;">' . $auxProveedor . '</td>
          </tr>
          <tr>
            <td style="padding:12px; border:1px solid #ccc; background-color:#f9f9f9; text-align:left; font-weight:bold;">MONTO ANULADO:</td>
            <td style="padding:12px; border:1px solid #ccc; text-align:left; color:#b91d1d; font-weight:bold; font-size:16px;">' . $auxMonto . '</td>
          </tr>
          <tr>
            <td style="padding:12px; border:1px solid #ccc; background-color:#f9f9f9; text-align:left; font-weight:bold;">SERVICIO:</td>
            <td style="padding:12px; border:1px solid #ccc; text-align:left;">' . $auxServicio . '</td>
          </tr>
          <tr>
            <td style="padding:12px; border:1px solid #ccc; background-color:#f9f9f9; text-align:left; font-weight:bold;">REFERENCIA / OT:</td>
            <td style="padding:12px; border:1px solid #ccc; text-align:left;">' . ($auxReferencia ?: 'S/R') . ' | OT: ' . $auxOT . '</td>
          </tr>
         </table>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="padding-top:20px;">
        <p style="font-size:12px; text-align:left; color:#b91d1d; font-weight:bold; margin:0 0 10px 0;">Este es un aviso automático de anulación de documentos contables.</p>
        <p style="color:grey; font-size:10px; margin:0 0 10px 0; line-height:1.2; text-align:left; border-bottom:1px solid #ccc; padding-bottom:8px;">
          <strong>AVISO LEGAL:</strong> La presente información se envía únicamente a la persona a la que va dirigida
          y puede contener información de carácter confidencial o privilegiada. Cualquier modificación, retransmisión,
          difusión u otro uso de esta información por personas o entidades distintas a la persona a la que va dirigida
          está prohibida. Si usted lo ha recibido por error, por favor contacte con el remitente y borre el mensaje de
          cualquier ordenador. <strong>Agencia de Embarques MIH</strong>.
        </p>
      </td>
    </tr>
  </table>
</body>
</html>';
?>
