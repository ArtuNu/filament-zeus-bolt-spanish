<?php

return [
    'label' => 'Formulario',
    'plural_label' => 'Formularios',
    'navigation_label' => 'Formularios',

    'form_id' => 'ID del Formulario',
    'extension' => 'Extensión',
    'forms' => 'Formularios',
    'inactive' => 'Inactivo',
    'active' => 'Activo',
    'status' => 'Estado',
    'notes' => 'Notas',
    'updated_at' => 'Actualizado el',
    'cant_delete' => 'No se puede eliminar un formulario vinculado a extensiones',
    
    'status_labels' => [
        'NEW' => 'Nuevo',
        'OPEN' => 'Abierto',
        'CLOSE' => 'Cerrado',
    ],

    'options' => [

        'tabs' => [
            'title' => [
                'label' => 'Título y Slug',
                'name' => 'Nombre del Formulario',
                'slug' => 'Slug del Formulario',
                'links' => 'Enlaces del Formulario',
                'category' => [
                    'label' => 'Categoría',
                    'hint' => 'Opcional. Organiza tus formularios en categorías',
                    'name' => 'Nombre',
                    'slug' => 'Slug',
                ],
            ],

            'details' => [
                'label' => 'Texto y Detalles',
                'description' => 'Descripción del Formulario',
                'description_help' => 'Se muestra bajo el título del formulario y se usa para SEO',
                'details' => 'Detalles del Formulario',
                'details_help' => 'Sección destacada sobre el formulario, ideal para instrucciones o detalles adicionales',
                'confirmation_message' => 'Mensaje de Confirmación',
                'confirmation_message_help' => 'Opcional. Se mostrará cuando alguien envíe una nueva respuesta',
            ],

            'display' => [
                'label' => 'Visualización y Acceso',
                'is_active' => 'Está Activo',
                'is_active_help' => 'Activa el formulario para permitir envíos',
                'require_login' => 'Requiere Inicio de Sesión',
                'require_login_help' => 'El usuario debe iniciar sesión o crear una cuenta para enviar una respuesta',
                'one_entry_per_user' => 'Una Respuesta por Usuario',
                'one_entry_per_user_help' => 'Impide que un usuario envíe más de una entrada',

                'show_as' => [
                    'label' => 'Mostrar formulario como',
                    'type' => [
                        'page' => 'En una sola página',
                        'wizard' => 'Como asistente (wizard)',
                        'tabs' => 'En pestañas (tabs)',
                    ],
                    'type_desc' => [
                        'page' => 'Mostrar todas las secciones en una sola página',
                        'wizard' => 'Separar cada sección en pasos',
                        'tabs' => 'Mostrar cada sección como una pestaña',
                    ],
                ],

                'ordering' => 'Ordenamiento',
            ],

            'advanced' => [
                'label' => 'Avanzado',
                'dates' => 'Fechas del Formulario',
                'dates_help' => 'Opcional. Define cuándo estará activo el formulario para recibir entradas',
                'start_date' => 'Fecha de Inicio',
                'end_date' => 'Fecha de Finalización',
                'emails_notifications' => 'Notificaciones por Email',
                'emails_notifications_help' => 'Opcional. Correos (separados por comas) que recibirán notificaciones de nuevas respuestas',
            ],

            'extensions' => [
                'label' => 'Extensiones',
            ],

            'design' => [
                'label' => 'Diseño',
                'logo' => 'Logo',
                'cover' => 'Portada',
            ],
        ],

        'conditional_visibility' => [
            'title' => 'Visibilidad Condicional',
            'label' => 'Habilitar Visibilidad Condicional',
            'field' => 'Mostrar cuando el campo:',
            'values' => 'tenga el valor:',
        ],

        'checked' => 'Marcado',
        'not_checked' => 'No marcado',
        'is_required' => 'Es obligatorio',
        'is_active' => 'Está activo',

        'hint' => [
            'title' => 'Opciones de Ayuda',
            'text' => 'Texto de Ayuda',
            'icon_tooltip' => 'Tooltip del Icono',
            'color' => 'Color de Ayuda',
            'label' => 'Ícono de Ayuda',
        ],

        'column_span_full' => [
            'help_text' => 'Mostrar este campo a lo ancho completo',
            'label' => 'Ancho Completo',
        ],

        'hidden' => [
            'label' => 'Etiqueta Oculta',
        ],

        'collections' => [
            'label' => 'Nombre de la Colección',
            'values' => 'Valores de la Colección',
            'value' => 'Valor',
            'value_hint' => 'Lo que verá el usuario',
            'key' => 'Clave',
            'key_hint' => 'Lo que se almacenará en el formulario',
            'is_default' => 'Seleccionado por defecto',
        ],

        'data_source' => [
            'label' => 'Fuente de Datos',
        ],

        'html_id' => 'ID HTML',
    ],

    'section' => [
        'name' => 'Nombre de la Sección',
        'description' => 'Descripción de la Sección',
        'fields' => 'Campos de la Sección',

        'options' => [
            'title' => 'Opciones de la Sección',
            'more' => 'Más opciones',
            'visual_options' => 'Opciones Visuales',
            'columns_hint' => 'Campos por fila',
            'columns_label' => 'Columnas de la Sección',
            'icon' => 'Ícono de la Sección',
            'compact' => 'Sección compacta',
            'add' => 'Agregar Sección',
            'aside' => 'Aparte',
            'borderless' => 'Sin Bordes',
            'borderless_help' => 'Mostrar la sección sin bordes',
        ],
    ],

    'widgets' => [
        'fields_label' => 'Campos',
        'responses_label' => 'Respuestas',
        'fields_responses' => 'Respuestas de Campos',
        'responses_entries' => 'Entradas de Respuestas',
        'entries_per_month' => 'Entradas por Mes',
        'responses_status' => 'Estado de las Respuestas',
        'per_day' => 'Por Día',
        'per_month' => 'Por Mes',
        'per_year' => 'Por Año',
        'responses_count' => 'Cantidad de Respuestas',
        'entries_per_month_desc' => 'entradas por mes',
    ],

    'fields' => [
        'add' => 'Agregar Campo',
        'settings' => 'Configuración avanzada del campo',
        'description' => 'Descripción del Campo',

        'options' => [
            'label' => 'Opciones del Campo',
            'general' => 'Opciones Generales',
            'color_type' => 'Tipo de Color',
            'allow_multiple' => 'Permitir Múltiples',
            'is_inline' => 'Mostrar en línea',
            'rows' => 'Filas',
            'cols' => 'Columnas',
            'min_length' => 'Longitud mínima',
            'max_length' => 'Longitud máxima',
            'min_value' => 'Valor mínimo',
            'max_value' => 'Valor máximo',
            'validation_options' => 'Opciones de Validación',
            'data_type' => 'Tipo de Dato',

            'data_type_types' => [
                'string' => 'texto',
                'email' => 'email',
                'numeric' => 'numérico',
                'password' => 'contraseña',
                'tel' => 'teléfono',
                'url' => 'url',
                'activeUrl' => 'url activa',
                'alpha' => 'solo letras',
                'alphaDash' => 'letras y guiones',
                'alphaNum' => 'alfanumérico',
                'ip' => 'IP',
                'ipv4' => 'IP v4',
                'ipv6' => 'IP v6',
                'macAddress' => 'dirección MAC',
            ],

            'visual_options' => 'Opciones Visuales',
            'prefix' => 'Prefijo',
            'suffix' => 'Sufijo',
            'prefix_icon' => 'Ícono de Prefijo',
            'suffix_icon' => 'Ícono de Sufijo',
            'prefix_icon_color' => 'Color del Ícono de Prefijo',
            'suffix_icon_color' => 'Color del Ícono de Sufijo',
            'on_icon' => 'Ícono Activado',
            'off_icon' => 'Ícono Desactivado',
            'on_color' => 'Color Activado',
            'off_color' => 'Color Desactivado',
            'yes' => 'Sí',
            'no' => 'No',
        ],

        'name' => 'Nombre del Campo',
        'type' => 'Tipo de Campo',

        'marks' => [
            'suffix' => 'marcas',
        ],
    ],

    'actions' => [
        'replicate' => 'Duplicar',
        'set_status' => 'Cambiar Estado',
        'prefilled_link' => 'Enlace Prefill',
        'prefilled_link_tooltip' => 'Obtener enlace prellenado',
        'short_link' => 'Enlace Corto',
        'open' => 'Abrir',
        'open_tooltip' => 'Abrir formulario',
        'open_tooltip_all' => 'Abrir todos los formularios',
    ],

    'responses_exists' => 'Existen Respuestas',
    'responses_count' => 'Cantidad de Respuestas',
    'entries' => 'Entradas',
    'browse_entries' => 'Ver Entradas',
    'view_all_entries' => 'Ver todas las entradas',
    'edit_form' => 'Editar Formulario',
    'view_form' => 'Ver Formulario',
];