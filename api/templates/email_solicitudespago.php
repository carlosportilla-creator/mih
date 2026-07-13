<?php
$aux_cuerpo = '<!DOCTYPE html>
<html>
<head>
  <title>AVISO SOLICITUD DE PAGO</title>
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
  ' . ((isset($isTest) && $isTest) ? '<div style="background-color:#d9534f; color:white; padding:15px; text-align:center; font-weight:bold; font-size:18px; margin-bottom:20px;">ESTE ES UN CORREO DE PRUEBA (SOLO ADMINISTRACIÓN)</div>' : '') . '
  ' . ((isset($auxEstado) && ($auxEstado == "PAGADO" || (isset($auxestado) && $auxestado == "4"))) ? '<div style="background-color:#d9534f; color:white; padding:15px; text-align:center; font-weight:bold; font-size:18px; margin-bottom:20px;">NOTIFICACIÓN DE PAGO: COMPROBANTE ADJUNTO</div>' : '') . '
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
              <p style="margin:0; font-size:14px; line-height:1.4;">Aviso Solicitud de Pago: <span style="color:#f59d27;">'  . $auxPuertoembarque . '</span></p>
              <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">NAVE: <span style="color:#f59d27;">' . $auxNombrenave . '</span></p>
               <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">ESTADO: <span style="color:#f59d27;">' . $auxEstado . '</span></p>
              <p style="margin:5px 0 0 0; font-size:14px; line-height:1.4;">' . $auxFecha . '</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Contenido principal -->
    <tr>
      <td style="padding:15px; border:1px solid #ccc; margin-top:20px;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:13px;">
          <tr>
            <td width="30%" style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">ID SOLICITUD DE PAGO:</td>
            <td width="70%" style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxId . '</td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Cliente:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxCliente . ' | ' . $auxRutCliente . '</td>
          </tr>
          <tr>

           <tr>
            <td colspan="2" style="padding:5px; border:1px solid #ccc;">
              <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr>
                  <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>OT / Instructivo:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxOT . ' | ' . $auxInstructivo . '
                  </td>
                  <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Broker:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxNombrebroker . '
                  </td>
                </tr>
              </table>
            </td>
          </tr>

            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;"></td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;"></td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Tipo Operacion:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;"><strong>' . $auxTipooperacion . '</strong></td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Booking:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxBooking . '</td>
          </tr>

          <tr>
            <td colspan="2" style="padding:5px; border:1px solid #ccc;">
              <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr>
                  <td width="40%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Referencia:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>' . $auxReferencia . ' </td>
                  <td width="30%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Fecha Solicitud:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxfechacreacion . '
                  </td>
                  <td width="30%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Fecha Pago:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxfechapagado . '
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Proveedor:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxProveedor . '</td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Servicio:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxServicio . '</td>
          </tr>
          <tr>
            <td colspan="2" style="padding:5px; border:1px solid #ccc;">
              <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr>

                  <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Cantidad:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxCantidad . '
                  </td>
                   <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Monto:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxMonto . '
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td colspan="2" style="padding:5px; border:1px solid #ccc;">
              <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr>

                  <td width="33.33%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Banco:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxBanco . '
                  </td>
                  <td width="33.33%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Tipo de Cuenta:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxTipoCuenta . '
                  </td>
                  <td width="33.33%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                    <strong>Numero de Cuenta:</strong>
                    <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                    ' . $auxNumeroCuenta . '
                  </td>
                </tr>
              </table>
            </td>
          </tr>
                    <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Email Proveedor:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxEmailProveedor . '</td>
          </tr>

        <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Notas:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxNotas . '</td>
          </tr>
                    <tr>
            <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">Usuario:</td>
            <td style="padding:10px; border:1px solid #ccc; text-align:left;">' . $auxUsuario . '</td>
          </tr>

        </table>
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
