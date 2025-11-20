Traducciones al Español para Lara Zeus Bolt (FilamentPHP)

Este repositorio contiene archivos de traducción al español neutro para el paquete Lara Zeus Bolt, utilizado para la creación y administración de formularios dentro de proyectos basados en FilamentPHP.

El objetivo es facilitar la integración del paquete en aplicaciones donde la interfaz debe estar completamente en español, evitando tener que traducir manualmente los archivos ofrecidos por defecto en inglés.

📦 Contenido

Este repositorio incluye traducciones para:

form.php

category.php

collection.php

field_types.php

response.php

Todas las cadenas han sido traducidas con coherencia, claridad y neutralidad, orientadas a aplicaciones profesionales.

📂 Estructura recomendada

Coloca los archivos dentro de:

resources/lang/vendor/zeus-bolt/es/

Si la carpeta no existe, créala manualmente.

🔧 Instalación

Instala el paquete Bolt si aún no lo tienes:

composer require lara-zeus/bolt php artisan bolt:install

Copia los archivos de traducción del repositorio dentro de:

resources/lang/vendor/zeus-bolt/es/

Asegúrate de definir el idioma por defecto de tu aplicación en config/app.php:

'locale' => 'es',

Si usas Filament con plugins:

->plugins([ SpatieTranslatablePlugin::make()->defaultLocales(['es']), BoltPlugin::make(), ])

🧩 Compatibilidad

Lara Zeus Bolt: v4lang.zip .x

FilamentPHP: v4

Laravel: v11–v12

🤝 Contribuciones

Las contribuciones son bienvenidas. Si deseas mejorar una traducción o agregar nuevas cadenas, podés abrir un Pull Request o crear un Issue.

📄 Licencia

Este proyecto se distribuye bajo la licencia MIT. Puedes usarlo libremente en proyectos personales o comerciales.