<?php

/**
 * Function: obtener datos api externa
 */

// require 'kint.phar';
// Kint\Renderer\RichRenderer::$theme = 'aante-light.css';


function gobbo_api_obtener_datos_api()
{
    $api_url = get_theme_mod('api_tramites');

    $id_entidad = get_theme_mod('id_entidad');

    $api_option = get_theme_mod('api_tramites_option', 'option_api');

    try {
        if ($api_option == 'option_local' || strlen($api_url) == 0) {
            return null;
        }

        $id_entidad = strlen($id_entidad) > 0 ? $id_entidad : '416';
        //code...
        // URL fake de prueba
        $url = strlen($api_url) > 0 ? $api_url . '/tramites?idEntidad=' . $id_entidad . '&limite=500&pagina=1' : 'https://test-tramites.agcs.agetic.gob.bo/ws/api/publico/tramites?idEntidad=416&limite=500&pagina=1';
        $args = array(
            'headers' => array(
                'Content-Type'  => 'application/json',
            ),
        );
        $response = wp_remote_get($url, $args);
        if (is_wp_error($response)) {
            return false; // Manejar el error
        }

        $datos = wp_remote_retrieve_body($response);
        $data = json_decode($datos, true);
    } catch (Exception  $ex) {
        $data = null;
    }

    return $data;
}

function gobbo_api_obtener_datos_api_servicios()
{
    $api_url = get_theme_mod('api_tramites');

    $id_entidad = get_theme_mod('id_entidad');

    $api_option = get_theme_mod('api_tramites_option', 'option_api');

    try {
        if ($api_option == 'option_local' || strlen($api_url) == 0) {
            return null;
        }

        $id_entidad = strlen($id_entidad) > 0 ? $id_entidad : '416';
        //code...
        // URL fake de prueba
        $url = strlen($api_url) > 0 ? $api_url . '/servicios?idEntidad=' . $id_entidad . '&limite=500&pagina=1' : 'https://test-tramites.agcs.agetic.gob.bo/ws/api/publico/tramites?idEntidad=416&limite=500&pagina=1';
        $args = array(
            'headers' => array(
                'Content-Type'  => 'application/json',
            ),
        );
        $response = wp_remote_get($url, $args);
        if (is_wp_error($response)) {
            return false; // Manejar el error
        }

        $datos = wp_remote_retrieve_body($response);
        $data = json_decode($datos, true);
    } catch (Exception  $ex) {
        $data = null;
    }

    return $data;
}

function gobbo_api_obtener_tramite($id_tramite)
{
    $api_url = get_theme_mod('api_tramites');

    $api_option = get_theme_mod('api_tramites_option', 'option_api');

    try {
        if ($api_option == 'option_local' || strlen($api_url) == 0) {
            return null;
        }


        //code...
        // URL fake de prueba
        $url = strlen($api_url) > 0 ? $api_url . '/tramites/' . $id_tramite : 'https://test-tramites.agcs.agetic.gob.bo/ws/api/publico/tramites/' . $id_tramite;
        $args = array(
            'headers' => array(
                'Content-Type'  => 'application/json',
            ),
        );
        $response = wp_remote_get($url, $args);
        if (is_wp_error($response)) {
            return false; // Manejar el error
        }

        $datos = wp_remote_retrieve_body($response);
        $data = json_decode($datos, true);
    } catch (Exception  $ex) {
        $data = null;
    }

    return $data;
}

function gobbo_api_obtener_html($url_armado)
{
    // var_dump('OSO entra en método gobbo_api_obtener_html');
    // var_dump('OSO entra en método gobbo_api_obtener_html');
    // var_dump('OSO entra en método gobbo_api_obtener_html');

    $api_url = get_theme_mod('api_tramites');

    $api_option = get_theme_mod('api_tramites_option', 'option_api');

    try {
        if ($api_option == 'option_local' || strlen($api_url) == 0) {
            return null;
        }
        $aux_url = explode("/publico", $api_url);
        //code...
        // URL fake de prueba
        $url = $url_armado;

        $args = array(
            // 'headers' => array(
            //     'Content-Type'  => 'application/json',
            // ),
        );
        $response = wp_remote_get($url, $args);
        if (is_wp_error($response)) {
            return false; // Manejar el error
        }
        // var_dump('OSO RESPONSE', $response['body']);
        // Kint::dump($response['body']);

        // $datos = wp_remote_retrieve_body($response);
        // $data = json_decode($datos, true);
        // var_dump('OSO data', $datos);
    } catch (Exception  $ex) {
        $data = null;
    }
    return $response['body'];
    // return $data;
}
function gobbo_api_obtener_url()
{
    $api_url = get_theme_mod('api_tramites');
    $aux_url = explode("/ws/api/publico", $api_url);
    return $aux_url[0];
}
