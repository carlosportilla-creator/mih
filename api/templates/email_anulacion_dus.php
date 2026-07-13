<?php
$aux_cuerpo = '<!DOCTYPE html>
<html> 
<head>
  <title>AVISO ANULACIÓN DUS</title>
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
  <!-- Cabecera de Alerta de Anulación -->
  <div style="background-color:#d9534f; color:white; padding:15px; text-align:center; font-weight:bold; font-size:20px; text-transform:uppercase; margin-bottom:10px;">
    ⚠️ DUS ANULADO / CANCELADO ⚠️
  </div>

  <!-- Contenedor principal -->
  <table width="750" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:750px; width:100%;">
    <!-- Header -->
    <tr>
      <td style="border-bottom:3px solid #d9534f; padding:15px 0;">
        <table border="0" cellspacing="0" cellpadding="0" width="100%">
          <tr>
            <td width="60" valign="middle" style="padding-right:15px;">
              <img src="' . EMAIL_LOGO_URL . '" alt="Logo de la Empresa" width="60" height="60" style="display:block; width:60px; height:auto;">
            </td>
            <td valign="middle">
              <p style="margin:0; font-size:14px; line-height:1.4;">Aviso Anulación DUS: <span style="color:#d9534f; font-weight:bold;">' . $auxDus . '</span></p>
              <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">NAVE: <span style="color:#333;">' . $auxNombrenave . '</span></p>
              <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">FECHA ANULACIÓN: ' . $auxFechaAnulacion . '</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Mensaje de Anulación Explicativo -->
    <tr>
      <td style="padding:20px 15px; background-color:#fcf8f2; border:1px solid #faebcc; margin-top:10px; color:#8a6d3b;">
        <strong>INFORMACIÓN IMPORTANTE:</strong> Se le informa que el siguiente Instructivo de Embarque ha sido <strong>ANULADO</strong> en nuestro sistema. Cualquier gestión previa vinculada a este DUS queda sin efecto.
      </td>
    </tr>

    <!-- Detalles de la Anulación Especiales -->
    <tr>
      <td style="padding:15px 0;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:13px;">
          <tr>
            <td width="30%" style="padding:15px; border:2px solid #d9534f; background-color:#f9f9f9; text-align:left; font-weight:bold;">N° RESOLUCIÓN:</td>
            <td width="70%" style="padding:15px; border:2px solid #d9534f; text-align:left; font-size:16px; color:#d9534f; font-weight:bold;">' . $auxResolucion . '</td>
          </tr>
          <tr>
            <td style="padding:15px; border:2px solid #d9534f; background-color:#f9f9f9; text-align:left; font-weight:bold;">MOTIVO LEGAL:</td>
            <td style="padding:15px; border:2px solid #d9534f; text-align:left;">' . nl2br($auxMotivo) . '</td>
          </tr>
         </table>
      </td>
    </tr>

    <!-- Datos Identificatorios del DUS (Preservados para referencia) -->
    <tr>
      <td style="padding:15px; border:1px solid #ccc; background-color:#fefefe;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:13px; color:#777;">
          <tr>
            <td width="30%" style="padding:8px; border:1px solid #eee; text-align:left; font-weight:bold;">EXPORTADOR:</td>
            <td width="70%" style="padding:8px; border:1px solid #eee; text-align:left;">' . $auxExportador . '</td>
          </tr>
          <tr>
            <td style="padding:8px; border:1px solid #eee; text-align:left; font-weight:bold;">REFERENCIA CLIENTE:</td>
            <td style="padding:8px; border:1px solid #eee; text-align:left;">' . $auxReferencia . '</td>
          </tr>
          <tr>
            <td style="padding:8px; border:1px solid #eee; text-align:left; font-weight:bold;">DUS:</td>
            <td style="padding:8px; border:1px solid #eee; text-align:left;">' . $auxDus . '</td>
          </tr>
           <tr>
            <td style="padding:8px; border:1px solid #eee; text-align:left; font-weight:bold;">BOOKING:</td>
            <td style="padding:8px; border:1px solid #eee; text-align:left;">' . $auxBooking . '</td>
          </tr>
          <tr>
            <td style="padding:8px; border:1px solid #eee; text-align:left; font-weight:bold;">ORIGEN / DESTINO:</td>
            <td style="padding:8px; border:1px solid #eee; text-align:left;">' . $auxPuertoembarque . ' -> ' . $auxPuertodestino . '</td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="padding-top:20px;">
        <p style="font-size:12px; text-align:left; color:#73a331; font-weight:bold; margin:0 0 10px 0;">Este es un aviso automático de anulación de documentos.</p>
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
