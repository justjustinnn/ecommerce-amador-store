🏪 Amador Online Store

Ecommerce básico desarrollado en PHP + MySQL, con funcionalidades completas para gestión de productos, carrito, compras y administración.

🚀 Funcionalidades principales
🛒 Tienda

Listado de productos

Búsqueda de productos

Agregar al carrito

Agregar a favoritos (Wishlist)

Ver detalle de producto

👤 Usuarios

Registro e inicio de sesión

Perfil de usuario con edición de datos

Historial de pedidos

📦 Pedidos

Finalización de compra

Registro de pedidos en base de datos

Vista de “Mis pedidos”

🔐 Panel de Administración

Crear productos

Editar productos

Eliminar productos

Subida de imágenes desde el panel

Dashboard simple

🗄️ Tecnologías utilizadas

PHP 8+

MySQL (XAMPP / Workbench)

HTML + CSS + JavaScript

Git / GitHub

📁 Estructura general
/ecommerce
│── index.php
│── producto.php
│── carrito.php
│── wishlist.php
│── mis_ordenes.php
│── ver_orden.php
│── perfil.php
│── perfil_guardar.php
│── comprar.php
│── estilos.css
│── db.php
│
└── admin/
    │── admin_dashboard.php
    │── admin_productos.php
    │── admin_producto_nuevo.php
    │── admin_producto_guardar.php
    │── admin_producto_editar.php
    │── admin_producto_eliminar.php

⚙️ Instalación

Clonar el repositorio:

git clone https://github.com/justjustinnn/ecommerce-amador-store.git


Importar la base de datos en MySQL.

Configurar la conexión en db.php.

Colocar la carpeta dentro de htdocs/ si usás XAMPP.

Abrir en navegador:

http://localhost/ecommerce

📝 Nota final

Este proyecto fue creado como parte de un trabajo académico, mostrando el uso de PHP, SQL y un flujo completo de ecommerce.
