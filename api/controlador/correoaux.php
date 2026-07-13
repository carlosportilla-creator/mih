$aux_cuerpo = '<!DOCTYPE html>
<html>

<head>
    <title>Email de Notificación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #646464;
            max-width: 750px;
            margin: auto;
        }

        header {
            display: flex;
            justify-content: start;
            align-items: center;
            border-bottom: 3px solid #f59d27;
            padding: 15px 0;
        }

        header img {
            width: 60px;
            height: 60px;
            padding-right: 15px;
        }

        header div {
            text-align: left;
        }

        header div p {
            margin: 0;
        }

        section {
            padding: 15px;
            border: 1px solid #ccc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .m-1 {
            padding: 2.5px !important;
        }

        .m-0 {
            padding: 0 !important;
        }

        th,
        td {
            padding: 15px;
            border: 1px solid #ccc;
            text-align: left;
        }

        footer p.no-imprimir {
            font-size: 12px;
            text-align: left;
            color: #73a331;
            font-weight: bold;
        }

        footer p.aviso-legal {
            color: grey;
            font-size: 10px;
            padding: 0px;
            margin-top: 0;
            margin-bottom: 10px;
            font-family: Arial, sans-serif;
            line-height: 120%;
            text-align: left;
            border-bottom: 1px solid #cccccc;
            padding-bottom: 8px
        }

        @media only screen and (max-width: 750px) {

            header,
            section,
            footer {
                padding: 10px;
            }

            th,
            td {
                padding: 10px;
            }
        }

        @media print {

            footer {
                display: none;
            }


            body {
                font-size: 12pt;
            }

            table {
                width: 100%;
                font-size: 10pt;
            }

            th,
            td {
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <header>
        <img src="https://mih.cl/resources/images/logo-mih.png" alt="Logo de la Empresa">
        <div>
            <p>Aviso Guía: <span style="color: #f59d27;">144185 - FRUSAN - VALPARAÍSO</span></p>
            <P>NAVE: <span style="color: #f59d27;">MAERSK BIRTAN</span></P>
            <p>01-09-2023 9:51:19</p>
        </div>
    </header>

    <main>
        <section>
            <table>
                <!-- Aquí iría el contenido de la tabla -->
                <tr>
                    <td><strong>GUIA DE DESPACHO:</strong></td>
                    <td>144185 - FRUSAN</td>
                </tr>
                <tr>
                    <td><strong>OT MIH / NAVE / REF. CLIENTE:</strong></td>
                    <td>20505 - MAERSK BINTAN - M873</td>
                </tr>
                <tr>
                    <td><strong>PUERTO EMBARQUE:</strong></td>
                    <td>VALPARAISO - CHILE</td>
                </tr>
                <tr>
                    <td><strong>PUERTO DESTINO / PAÍS:</strong></td>
                    <td>ACAJUTLA - EL SALVADOR</td>
                </tr>
                <tr>
                    <td><strong>DUS:</strong></td>
                    <td>11593830-5</td>
                </tr>
                <tr>
                    <td><strong>COD. RECIBIDOR:</strong></td>
                    <td>2317 - IMPORFRUT (SALV)</td>
                </tr>
                <tr>
                    <td class="m-1">
                        <table>
                            <tr>
                                <td><strong>CAJAS:</strong>
                                    <hr> 1029
                                </td>

                                <td><strong>PALLETS:</strong>
                                    <hr> 21
                                </td>

                            </tr>
                        </table>
                    </td>
                    <td class="m-1">
                        <table>
                            <tr>
                                <td><strong>TOTAL KN:</strong>
                                    <hr> 20.580,00
                                </td>

                                <td><strong>TOTAL KB:</strong>
                                    <hr> 22.792,35
                                </td>

                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td><strong>ESPECIE / VARIEDAD:</strong></td>
                    <td>MANZANAS - AC ROYAL GALA</td>
                </tr>

                <tr>
                    <td><strong>CONDUCTOR:</strong> MAURICIO OROZCO</td>
                    <td><strong>RUT:</strong> 2.888.999-K</td>
                </tr>
                <tr>
                    <td><strong>TELEFÓNO:</strong> +56 9 5555 5678</td>
                    <td><strong>PATENTE / CARRO:</strong> VA2345 - ??????</td>
                </tr>

                <tr>
                    <td class="m-1">
                        <table>
                            <tr>
                                <td><strong>SIGLA:</strong>
                                    <hr> SUDU802576-6
                                </td>

                                <td><strong>SELLO:</strong>
                                    <hr> MLCL0174809
                                </td>

                            </tr>
                        </table>
                    </td>
                    <td class="m-1">
                        <table>
                            <tr>
                                <td><strong>VGM:</strong>
                                    <hr> 4.620,00
                                </td>

                                <td><strong>PACKING:</strong>
                                    <hr> SAN FERNANDO
                                </td>

                            </tr>
                        </table>
                    </td>
                </tr>
                <!-- ... -->
            </table>
        </section>
    </main>

    <footer>
        <p class="no-imprimir">Por favor, no imprimas este correo si no es necesario. Piensa en el medio ambiente</p>
        <p class="aviso-legal">
            <strong>AVISO LEGAL:</strong> La presente información se envía únicamente a la persona a la que va dirigida
            y puede contener información de carácter confidencial o privilegiada. Cualquier modificación, retransmisión,
            difusión u otro uso de esta información por personas o entidades distintas a la persona a la que va dirigida
            está prohibida. Si usted lo ha recibido por error, por favor contacte con el remitente y borre el mensaje de
            cualquier ordenador. <strong>Agencia de Embarques MIH</strong>, no asume ninguna responsabilidad derivada
            del hecho de que terceras personas puedan llegar a conocer el contenido de este mensaje durante su
            transmisión.
        </p>
    </footer>
</body>

</html>
';