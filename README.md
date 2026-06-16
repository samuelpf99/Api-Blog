# 📖 Caso de Uso y Aspectos Relevantes

## 🎯 Objetivo del Proyecto
El proyecto consiste en una **API para la creación y gestión de blogs**, desarrollada en **Laravel**.  
Su propósito es ofrecer un backend modular y seguro que permita manejar publicaciones, categorías, comentarios, reacciones, usuarios, roles y permisos de manera eficiente.

## 🔑 Características Principales
- Generación automática de documentación mediante la librería **dedoc/scramble**.
- Protección de rutas con **gates** y **guards** basados en roles y permisos.
- Arquitectura modular: cada entidad (*Posts, Comments, Media, Tags, Roles, Users*, etc.) se gestiona en su propio módulo.
- Autenticación con **Laravel Sanctum** para el manejo de tokens y sesiones seguras.
- Control de acceso granular mediante **UserPermission** y **Gates**.

## 🧩 Casos de Uso
### Gestión de Posts
- Crear, actualizar, eliminar y listar publicaciones.  
- Acceso controlado por permisos: autores pueden crear y editar sus posts, administradores tienen control total.

### Gestión de Categorías
- Organización de los posts en categorías.  
- Solo usuarios con permisos específicos pueden crear, actualizar o eliminar categorías.

### Comentarios
- Los miembros pueden comentar en publicaciones.  
- Autores y administradores pueden moderar y eliminar comentarios.

### Reacciones a Posts
- Los usuarios pueden dar "likes" o reacciones a publicaciones.  
- Controlado por permisos de creación y eliminación de reacciones.

### Gestión de Usuarios y Roles
- Administración de usuarios, asignación de roles y permisos.  
- Roles predefinidos: **member**, **author**, **admin**.

### Gestión de Media
- Subida y administración de archivos multimedia asociados a posts.  
- Controlado por permisos de propietario y administrador.

### Tags
- Etiquetado de publicaciones para mejorar la organización y búsqueda.

## 🔒 Seguridad y Control de Acceso
- **Roles definidos**:  
  - *Member*: acceso limitado a lectura y creación de comentarios/reacciones.  
  - *Author*: creación y gestión de sus propios posts y media.  
  - *Admin*: acceso completo a todos los recursos.  

- **Permisos granulares**: cada acción (crear, leer, actualizar, eliminar) está asociada a un permiso específico, lo que permite un control detallado sobre las operaciones.
