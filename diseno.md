## logica de negocio ##
- objectivo es que los usuarios puedan: 
  - registrarse, loguearse
  - crear, ver, eliminar y programar posts
  - crear, ver y eliminar comentarios
  
## tablas ##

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


## modulos ##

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

## Crear un base form request ##
- que cada form request pueda elegir 