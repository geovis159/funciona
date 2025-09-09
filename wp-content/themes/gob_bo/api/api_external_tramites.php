<?php

/**
 * Function: obtener datos api externa
 */

 function obtener_datos_api_externa() {
    try {
        //code...
        $url = 'https://pokeapi.co/api/v2/ability/?limit=20&offset=20';
        $bearer_token = "tu_token_aqui";
        $args = array(
            'headers' => array(
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $bearer_token,
            ),
        );
        $response = wp_remote_get($url, $args);
        
        
        if (is_wp_error($response)) {
            return false; // Manejar el error
        }
        
        $datos = wp_remote_retrieve_body($response);
        $data = json_decode($datos, true);
    } catch ( Exception  $ex) {
        $data = null;
    }

    return $data;
}



