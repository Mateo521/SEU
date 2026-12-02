<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }


    acf_add_local_field_group(array(
        'key'      => 'group_6aec8534ee0f7',
        'title'    => 'Datos de la Reserva',
        'fields'   => array(

            array(
                'key'       => 'field_tab_res_solicitante',
                'label'     => 'Solicitante',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'         => 'field_6aec85356b1fc',
                'label'       => 'Nombre y Apellido',
                'name'        => 'nombre',
                'type'        => 'text',
                'wrapper'     => array('width' => '50'),
            ),
            array(
                'key'         => 'field_6aec85446b1fe',
                'label'       => 'DNI',
                'name'        => 'dni',
                'type'        => 'text',
                'wrapper'     => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aec85506b201',
                'label'       => 'Profesión / Ocupación',
                'name'        => 'profesion',
                'type'        => 'text',
                'wrapper'     => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aec85406b1fd',
                'label'       => 'Correo Electrónico',
                'name'        => 'correo',
                'type'        => 'email',
                'wrapper'     => array('width' => '33'),
            ),
            array(
                'key'         => 'field_6aec85496b1ff',
                'label'       => 'Teléfono',
                'name'        => 'telefono',
                'type'        => 'text',
                'wrapper'     => array('width' => '33'),
            ),
            array(
                'key'         => 'field_6aec854d6b200',
                'label'       => 'Domicilio',
                'name'        => 'domicilio',
                'type'        => 'text',
                'wrapper'     => array('width' => '34'),
            ),


            array(
                'key'       => 'field_tab_res_evento',
                'label'     => 'Sala y Horarios',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'           => 'field_6aec85546b202',
                'label'         => 'Sala',
                'name'          => 'sala',
                'type'          => 'select',
                'choices'       => array(
                    'Auditorio' => 'Auditorio',
                    'Microcine' => 'Microcine',
                ),
                'return_format' => 'value',
                'ui'            => 1,
                'wrapper'       => array('width' => '25'),
            ),
            array(
                'key'            => 'field_6aec857e6b204',
                'label'          => 'Hora de armado',
                'name'           => 'hora_armado',
                'type'           => 'time_picker',
                'display_format' => 'H:i',
                'return_format'  => 'H:i',
                'wrapper'        => array('width' => '25'),
            ),
            array(
                'key'            => 'field_6aec859f6b205',
                'label'          => 'Hora del espectáculo',
                'name'           => 'hora_espectaculo',
                'type'           => 'time_picker',
                'display_format' => 'g:i a',
                'return_format'  => 'g:i a',
                'wrapper'        => array('width' => '25'),
            ),
            array(
                'key'            => 'field_6aec85ad6b206',
                'label'          => 'Hora de finalización',
                'name'           => 'hora_fin',
                'type'           => 'time_picker',
                'display_format' => 'g:i a',
                'return_format'  => 'g:i a',
                'wrapper'        => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aec85766b203',
                'label'       => 'Descripción de la actividad',
                'name'        => 'actividad',
                'type'        => 'textarea',
                'rows'        => 3,
                'placeholder' => 'Detalle de la actividad o espectáculo...',
            ),


            array(
                'key'       => 'field_tab_res_avales',
                'label'     => 'Entidad y Avales',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'         => 'field_6aec85c06b207',
                'label'       => 'Entidad organizadora',
                'name'        => 'entidad',
                'type'        => 'text',
                'wrapper'     => array('width' => '100'),
            ),
            array(
                'key'         => 'field_6aec85c76b208',
                'label'       => 'Aval UNSL',
                'name'        => 'aval_unsl',
                'type'        => 'text',
                'wrapper'     => array('width' => '50'),
            ),
            array(
                'key'         => 'field_6aec85cc6b209',
                'label'       => 'Aval externo / ajeno',
                'name'        => 'aval_ajeno',
                'type'        => 'text',
                'wrapper'     => array('width' => '50'),
            ),


            array(
                'key'       => 'field_tab_res_tecnica',
                'label'     => 'Requerimientos Técnicos',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'           => 'field_6aec85e56b20a',
                'label'         => 'Equipamiento solicitado',
                'name'          => 'req_tecnicos',
                'type'          => 'select',
                'choices'       => array(
                    '1 mic atril'           => '1 mic atril',
                    '1 mic mesa'            => '1 mic mesa',
                    'Proyección imágenes'   => 'Proyección imágenes',
                    'Proyección videos'     => 'Proyección videos',
                    'Reunión híbrida'       => 'Reunión híbrida',
                    '1 Mic preguntas'       => '1 Mic preguntas',
                    'Espectáculo artístico' => 'Espectáculo artístico',
                ),
                'multiple'      => 1,
                'ui'            => 1,
                'return_format' => 'value',
                'placeholder'   => 'Seleccionar requerimientos...',
            ),
            array(
                'key'         => 'field_6aec86156b20b',
                'label'       => 'Otros requerimientos',
                'name'        => 'req_otro',
                'type'        => 'text',
                'placeholder' => 'Especificar si requiere equipamiento adicional...',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'reserva_cc',
                ),
            ),
        ),
        'position' => 'normal',
        'style'    => 'default',
    ));


    acf_add_local_field_group(array(
        'key'      => 'group_6aec7550aeb8d',
        'title'    => 'Detalles de la Diplomatura',
        'fields'   => array(
            array(
                'key'           => 'field_6aec7552d28bc',
                'label'         => 'Resolución (PDF)',
                'name'          => 'resolucion_pdf',
                'type'          => 'file',
                'return_format' => 'array',
                'library'       => 'all',
                'mime_types'    => 'pdf',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'diplomatura',
                ),
            ),
        ),
        'position' => 'normal',
        'style'    => 'default',
    ));


    acf_add_local_field_group(array(
        'key'      => 'group_6aeb1d71220ff',
        'title'    => 'Detalles de la Formación',
        'fields'   => array(
            array(
                'key'            => 'field_6aeb1d8603f11',
                'label'          => 'Fecha de inicio',
                'name'           => 'fecha_inicio',
                'type'           => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format'  => 'd/m/Y',
                'first_day'      => 1,
                'wrapper'        => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aeb1d9e03f13',
                'label'       => 'Duración',
                'name'        => 'duracion',
                'type'        => 'text',
                'placeholder' => 'Ej: 3 meses / 40 hs',
                'wrapper'     => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aeb1d9903f12',
                'label'       => 'Arancel',
                'name'        => 'arancel',
                'type'        => 'text',
                'placeholder' => 'Ej: Gratuito / $...',
                'wrapper'     => array('width' => '25'),
            ),
            array(
                'key'           => 'field_6aeb1dbc03f16',
                'label'         => 'Estado de inscripciones',
                'name'          => 'sin_inscripciones',
                'type'          => 'true_false',
                'ui'            => 1,
                'ui_on_text'    => 'Cerradas',
                'ui_off_text'   => 'Abiertas',
                'default_value' => 0,
                'wrapper'       => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aeb1d718c727',
                'label'       => 'Sede / Lugar',
                'name'        => 'sede',
                'type'        => 'text',
                'wrapper'     => array('width' => '50'),
            ),
            array(
                'key'         => 'field_6aeb1d8103f10',
                'label'       => 'Destinatarios',
                'name'        => 'destinatarios',
                'type'        => 'text',
                'wrapper'     => array('width' => '50'),
            ),
            array(
                'key'         => 'field_6aeb1da603f14',
                'label'       => 'Responsable / Docente',
                'name'        => 'responsable',
                'type'        => 'text',
                'wrapper'     => array('width' => '50'),
            ),
            array(
                'key'         => 'field_6aeb1dad03f15',
                'label'       => 'Correo de consultas',
                'name'        => 'correo_consultas',
                'type'        => 'text',
                'placeholder' => 'consultas@unsl.edu.ar',
                'wrapper'     => array('width' => '50'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'capacitacion',
                ),
            ),
        ),
        'position' => 'normal',
        'style'    => 'default',
    ));


    acf_add_local_field_group(array(
        'key'      => 'group_6aec88634392d',
        'title'    => 'Detalles del Evento',
        'fields'   => array(
            array(
                'key'            => 'field_6aec886391015',
                'label'          => 'Fecha del Evento',
                'name'           => 'fecha_evento',
                'type'           => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format'  => 'Ymd',
                'first_day'      => 1,
                'wrapper'        => array('width' => '30'),
            ),
            array(
                'key'         => 'field_6aec889491016',
                'label'       => 'Hora',
                'name'        => 'hora_evento',
                'type'        => 'text',
                'placeholder' => 'Ej: 18:00 hs',
                'wrapper'     => array('width' => '25'),
            ),
            array(
                'key'         => 'field_6aec88a191017',
                'label'       => 'Lugar',
                'name'        => 'lugar_evento',
                'type'        => 'text',
                'placeholder' => 'Ej: Auditorio Mauricio López',
                'wrapper'     => array('width' => '45'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'evento_agenda',
                ),
            ),
        ),
        'position' => 'normal',
        'style'    => 'default',
    ));


    acf_add_local_field_group(array(
        'key'      => 'group_6aedfd088c099',
        'title'    => 'Opciones de Portada',
        'fields'   => array(
            array(
                'key'           => 'field_6aedfd090221e',
                'label'         => 'Destacar en carrusel',
                'name'          => 'destacar_portada',
                'type'          => 'true_false',
                'ui'            => 1,
                'ui_on_text'    => 'Sí',
                'ui_off_text'   => 'No',
                'default_value' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'post',
                ),
            ),
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'capacitacion',
                ),
            ),
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'diplomatura',
                ),
            ),
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'evento_agenda',
                ),
            ),
        ),
        'position' => 'side',
        'style'    => 'default',
    ));


    acf_add_local_field_group(array(
        'key'      => 'group_6af4759dd5673',
        'title'    => 'Premios Institucionales',
        'fields'   => array(

            array(
                'key'       => 'field_tab_premio_polo',
                'label'     => 'Premio Polo',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'         => 'field_6af4759e49d42',
                'label'       => 'URL de Bases (Polo)',
                'name'        => 'polo_bases_url',
                'type'        => 'url',
                'placeholder' => 'https://...',
            ),
            array(
                'key'          => 'field_6af475ab49d43',
                'label'        => 'Tabla Histórico Polo',
                'name'         => 'polo_tabla_historico',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 1,
            ),


            array(
                'key'       => 'field_tab_premio_lopez',
                'label'     => 'Premio López',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'         => 'field_6af4762349d44',
                'label'       => 'URL de Resolución (López)',
                'name'        => 'lopez_resolucion_url',
                'type'        => 'url',
                'placeholder' => 'https://...',
            ),
            array(
                'key'          => 'field_6af4763049d45',
                'label'        => 'Tabla Histórico López',
                'name'         => 'lopez_tabla_historico',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page',
                    'operator' => '==',
                    'value'    => '105',
                ),
            ),
        ),
        'position' => 'normal',
        'style'    => 'default',
    ));
});