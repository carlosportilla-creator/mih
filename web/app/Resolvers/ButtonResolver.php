<?php

namespace App\Resolvers;

class ButtonResolver
{
  public static $buttonClass = 'btn btn-datatable btn-icon btn-transparent-dark';

  public static function getButtons($value, $auxDspBorrar, $auxDspLeer, $auxDspActualizar, $entity)
  {
    $detDepBorrar = ($auxDspBorrar == "1")
      ? '<button class="' . self::$buttonClass . '" type="button" onclick="btnEli' . $entity . '(' . $value["id"] . ')"><i data-feather="trash-2"></i></button>'
      : '';

    $detDepLeer = ($auxDspLeer == "1")
      ? '<button class="' . self::$buttonClass . '" type="button" onclick="btnVer' . $entity . '(' . $value["id"] . ')"><i data-feather="clipboard"></i></button>'
      : '';

    $detDepActualizar = ($auxDspActualizar == "1")
      ? '<button class="' . self::$buttonClass . '" type="button" onclick="btnAct' . $entity . '(' . $value["id"] . ')"><i data-feather="edit"></i></button>'
      : '';

    $detDepLeer = ($auxDspActualizar == "1") ? '' : $detDepLeer;

    return $detDepLeer . $detDepActualizar . $detDepBorrar;
  }
}
