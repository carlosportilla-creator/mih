// Agrega estado activo a los enlaces de navegación en la barra lateral
var path = window.location.href; // porque la propiedad 'href' del elemento DOM es la ruta absoluta

function getBasePath(linkHref) {
  // Utiliza una expresión regular para obtener la parte antes del último guion "-"
  var baseLink = linkHref.match(/^(.*?)(?:-[a-z0-9]+)*$/i)[1];

  return baseLink;
}

$("#layoutSidenav_nav .sidenav a.nav-link").each(function () {
  // Obtiene la base de la ruta del enlace
  var baseLink = getBasePath(this.href);

  // Obtiene la base de la ruta de la URL actual
  var basePath = getBasePath(path);

  if (baseLink === basePath) {
    $(this).addClass("active"); // Agrega la clase 'active' al enlace actual
    $(this).parents(".collapse").addClass("show"); // Agrega la clase 'show' al elemento padre .collapse
    $(this).parents(".collapse").prev("a").addClass("active"); // Agrega la clase 'active' al enlace de navegación padre
  }
});

// Toggle the side navigation
$("#sidebarToggle").click(function (e) {
  e.preventDefault();
  $("body").toggleClass("sidenav-toggled");
});

// Show the alert modal when the window is loaded
$(window).on("load", function () {
  $("#alertModal").modal("show");
});
