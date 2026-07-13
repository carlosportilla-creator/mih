<div class="contact-section">
  <div class="container-fluid">
    <div class="row login-box">
      <div class="col-lg-6 align-self-center pad-0 form-section" id="ingUsr">
        <div class="form-inner">
          <a href="" class="logos"></a>
          <h3>Iniciar Sesión</h3>
          <form method="POST">
            <div class="form-group form-box">
              <input class="form-control input-text" type="email" name="ingUsuario" value="" placeholder="Email" />
              <span class="invalid-feedback" role="alert" for="email">
                <strong>Message</strong>
              </span>
            </div>

            <div class="form-group form-box">
              <input class="form-control input-text" type="password" name="ingPassword" :value="" placeholder="Password" />
              <span class="invalid-feedback" role="alert" for="password">
                <strong>Message</strong>
              </span>
            </div>

            <div class="checkbox form-group clearfix">

              <a class="forgot-password" onclick="btnRecuperarPass()">Recuperar Contraseña</a>
            </div>

            <div class="form-group">
              <button class="btn btn-primary w-100">LogIn.</button>
              </div>
              <div id="mnserroru"> </div>
            </form>
          </div>
          <?php


          $login = new ControladorUsuarios();
          $login->ctrIngresoUsuario();

          ?>
        </div>

        <div class=" col-lg-6 align-self-center pad-0 form-section" id="recPass" style="display: none">
                <div class="form-inner">
                  <a href="" class="logos"></a>
                  <h3>Recuperar Contraseña</h3>

                  <div class="form-group form-box">
                    <input class="form-control input-text" type="email" id="enviarCorreo" placeholder="Ingrese su Email" />
                    <span class="invalid-feedback" role="alert" for="email">
                      <strong>Message</strong>
                    </span>
                  </div>


                  <div class="checkbox form-group clearfix">

                    <a class="forgot-password" onclick="btnVolverLogin()">Volver</a>
                  </div>

                  <div class="form-group">
                    <button class="btn btn-primary w-100" onclick="btnEnviarNuevoPass()">Enviar</button>
                  </div>

                </div>

            </div>

            <div class="col-lg-6 bg-color-15 pad-0 none-992 bg-img">
              <div class="info clearfix">
                <h1>Welcome to <a href="">MIHSystem</a></h1>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                  been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                  galley of type and scrambled it to make a type</p>
              </div>
            </div>
        </div>
      </div>
    </div>
