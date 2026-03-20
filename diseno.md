## tablas

- Users:
    - id
    - name
    - email
    - password
    - state(active, inactive, suspended)

- Posts:
    - id
    - title
    - content
    - state(draft, published, unpublished)
    - author_id

- Comments:
    - id
    - content
    - author_id
    - post_id

- Roles:
    - id
    - name

- Permissions:
    - id
    - name

- Role_Permission:
    - id
    - role_id
    - permission_id

## modulos

- authentication
  servicios - registro y login
  dtos

- post
  servicios -
  repositorio
  dtos

- comments
  servicios -
  repositorio
  dtos

## logica de negocio

- autenticacion:
    - registro
    - login
    - obtener perfil

- crud de post:

- crud de comentarios:

- categorias y etiquetas:

- seguridad y control:
    - jwt con claim de roles

- notificaciones:

- busqueda avanzada:

- roles:
  _Sin login (público):_
    - post.read.all
    - category.read
    - tag.read

    _Con login (reader):_
    - post.read.all
    - category.read
    - tag.read
    - comment.create.own
    - like.create.own
    - notification.read.own

    _Con login (author):_
    - Todo lo anterior + post.create.own, post.update.own, post.delete.own.

    _Admin:_
    Todos los permisos (_._.\*).

- roles:
    - post.read.any
    - post.read.own
    - post.create.own
    - post.update.any
    - post.update.own
    - post.delete.any
    - post.delete.own

    - comments.read.any
    - comments.read.own
    - comments.create.own
    - comments.update.any
    - comments.update.own
    - comments.delete.any
    - comments.delete.own

    - users.read.any
    - users.read.own
    - users.create.any
    - users.update.any
    - users.update.own
    - users.delete.any
    - users.delete.own

    - categories.read.any
    - categories.read.own
    - categories.create.any
    - categories.update.any
    - categories.update.own
    - categories.delete.any
    - categories.delete.own

    - tags.read.any
    - tags.read.own
    - tags.create.any
    - tags.update.any
    - tags.update.own
    - tags.delete.any
    - tags.delete.own

    - notifications.read.any
    - notifications.read.own
    - notifications.create.any
    - notifications.update.any
    - notifications.update.own
    - notifications.delete.any
    - notifications.delete.own

    - likes.read.any
    - likes.read.own
    - likes.create.any
    - likes.update.any
    - likes.update.own
    - likes.delete.any
    - likes.delete.own