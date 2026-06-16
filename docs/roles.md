# 👥 Roles del Sistema

## 📚 Permisos Disponibles

### Posts

- **posts.read.any** → Leer cualquier publicación.
- **posts.create** → Crear nuevas publicaciones.
- **posts.update.any** → Actualizar cualquier publicación.
- **posts.delete.any** → Eliminar cualquier publicación.

### Comments

- **comments.read.any** → Leer cualquier comentario.
- **comments.create** → Crear nuevos comentarios.
- **comments.update.any** → Actualizar cualquier comentario.
- **comments.delete.any** → Eliminar cualquier comentario.

### Users

- **users.read.any** → Leer información de cualquier usuario.
- **users.create** → Crear nuevos usuarios.
- **users.update.any** → Actualizar cualquier usuario.
- **users.delete.any** → Eliminar cualquier usuario.

### Permissions

- **permissions.read** → Leer permisos disponibles en el sistema.

### Roles

- **role.read** → Leer roles existentes.
- **role.create** → Crear nuevos roles.
- **role.update.any** → Actualizar cualquier rol.
- **role.delete.any** → Eliminar cualquier rol.

### Media

- **media.read.any** → Leer cualquier archivo multimedia.
- **media.create** → Subir nuevos archivos multimedia.
- **media.update.any** → Actualizar cualquier archivo multimedia.
- **media.delete.any** → Eliminar cualquier archivo multimedia.

### Categories

- **categories.read** → Leer categorías.
- **categories.create** → Crear nuevas categorías.
- **categories.update** → Actualizar categorías.
- **categories.delete** → Eliminar categorías.

### Tags

- **tags.read** → Leer etiquetas.
- **tags.create** → Crear nuevas etiquetas.
- **tags.update** → Actualizar etiquetas.
- **tags.delete** → Eliminar etiquetas.

### Reactions

- **reactions.read.any** → Leer cualquier reacción.
- **reactions.create** → Crear nuevas reacciones.
- **reactions.update.any** → Actualizar cualquier reacción.
- **reactions.delete.any** → Eliminar cualquier reacción.

---

## 📖 Roles y Permisos

### Member

- posts.read.any
- media.read.any
- categories.read
- tags.read
- comments.read.any
- comments.create
- reactions.read.any
- reactions.create

### Author

- posts.read.any
- posts.create
- categories.read
- media.read.any
- media.create
- tags.read
- comments.create
- comments.read.any
- reactions.create
- reactions.read.any

### Admin

- **Todos los permisos disponibles**  
  (incluye todos los listados arriba: posts, comments, users, permissions, roles, media, categories, tags, reactions)
