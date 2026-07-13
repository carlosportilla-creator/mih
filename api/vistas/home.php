<!DOCTYPE html>
<html lang="en">  
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentaci&oacute;n API MIH</title>

    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.2.1/flatly/bootstrap.min.css" integrity="sha512-wIYoddftNw7JnaeYbKG4yL4CGGBYBhmcFEw8qobAu8zsDmEW/ZxfeWXyNbiUZ4BE5me64k2JuJRP9r2/i0Ty1Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    
<div class="container-fluid">

<div class="row flex-nowrap">
        <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-primary fixed-top">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                
                <a href="/" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                    <span class="fs-5 d-none d-sm-inline">Documentacion API MIH</span>
                </a>
                
                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start list-group" id="menu">
                    
                    <?php foreach($datos["rutas"][0] as $ruta): ?>
                        
                    <li>
                        <a href="#<?= $ruta["ref"] ?>" data-bs-toggle="collapse" class="nav-link px-0 align-middle">
                            <i class="<?= $ruta["icono"] ?>"></i> <span class="ms-1 d-none d-sm-inline"><?= $ruta["nombre_ruta"] ?></span> </a>
                            <ul class="collapse nav flex-column ms-1" id="<?= $ruta["ref"] ?>" data-bs-parent="#menu">
                            
                            <?php foreach($ruta["datos"] as $metodo): ?>
                                <li class="w-100">
                                    <a href="#<?= $metodo["ref"] ?>" class="nav-link px-0"> <span class="ms-3 d-none d-sm-inline"><?= $metodo["nombre"] ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>

                    <?php endforeach; ?>
                    
                </ul>
                <hr>
                
            </div>
        </div>
        <div class="col py-3 bg-light offset-md-3 offset-xl-2">
            <h1>Documentaci&oacute;n API MIH</h1>
            <p class="lead">
            Referencia de la API MIH con detalle de los m&eacute;todos disponibles, par&aacute;metros de entrada y ejemplos de respuestas. 
            </p>
            
            <div class="container-fluid pt-3">
                <?php foreach($datos["rutas"][0] as $ruta): ?>
                    <h2><?= $ruta["nombre_ruta"] ?></h2>
                    <hr>

                    <?php foreach($ruta["datos"] as $metodo): ?>
                        
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="pb-3" id="<?= $metodo["ref"] ?>"><?= $metodo["nombre"] ?></h3>
                            
                                <div class="row">
                                    <div class="col-8">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr><td class="table-primary">Descripci&oacute;n</td><td><?= $metodo["descripcion"] ?></td></tr>
                                                <tr><td class="table-primary">M&eacute;todo</td><td><?= $metodo["metodo"] ?></td></tr>
                                                <tr><td class="table-primary">URL</td><td><?= $metodo["url"] ?></td></tr>
                                                <tr><td class="table-primary">Ejemplo URL</td><td><?= URL_BASE . $metodo["ejemplo_url"] ?></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <h5 class="pt-3">Detalle par&aacute;metros de entrada</h5>

                                <?php if(count($metodo["parametros"]) == 0): ?>

                                    <div class="row">
                                        <div class="col-5">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr class="table-success"><td>Sin par&aacute;metros de entrada</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                <?php else: ?>

                                    <div class="row">
                                    <div class="col-10">
                                        <table class="table table-bordered">
                                            <thead class="table-success">
                                                <tr><td>Par&aacute;metro</td><td>Tipo Par&aacute;metro</td><td>Tipo Dato</td><td>Observaci&oacute;n</td></tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($metodo["parametros"] as $param): ?>
                                                    <tr>
                                                        <td><?= $param["nm_parametro"] ?></td>
                                                        <td><?= $param["tipo_parametro"] ?></td>
                                                        <td><?= $param["tipo_dato"] ?></td>
                                                        <td><?= $param["observacion"] ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <?php endif; ?>

                                <h5 class="pt-3">Ejemplo respuesta</h5>
                                <div class="row">
                                    <div class="col-5">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td class="table-primary">
                                                        <!-- <pre><?= $metodo["ejemplo_respuesta"] ?></pre> -->
                                                        <pre><?= json_encode($metodo["ejemplo_respuesta"], JSON_PRETTY_PRINT) ?></pre>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                
                
                <?php endforeach; ?>

            </div>



        </div>
    </div>
</div>






</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>