<?php
class LoginView {
  
  /**
   * Este metodo enseña los archivos de la vista
   * @param $template, fichero que contiene una tabla o un formulario
   * @param $content array/objecto con los valores que queremos que aparezcan en el fichero $template
   * @return none
   */
  public function display($template = NULL, $content = NULL) {
    // Convertir el contenido en variables accesibles en la vista
    if (is_array($content)) {
      extract($content); // Esto crea variables con los nombres de las claves del array
    } elseif (is_object($content)) {
      extract(get_object_vars($content));
    }

    // Incluir el template
    if (!empty($template)) {
      include($template);
    }
  }
}