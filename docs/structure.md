# Estructura de carpetas #

app/Modules
├── Auth
│   ├── Actions
│   │   ├── UserLoginAction.php
│   │   ├── UserLogoutAction.php
│   │   └── UserRegisterAction.php
│   ├── Controllers
│   │   └── AuthController.php
│   ├── Dtos
│   │   ├── UserLoginDto.php
│   │   ├── UserRegisterDto.php
│   │   └── UserRegisterMemberDto.php
│   ├── Exceptions
│   │   ├── AuthServiceException.php
│   │   ├── UserAlreadyLoggedException.php
│   │   ├── UserInvalidCredentialsException.php
│   │   ├── UserLoginActionException.php
│   │   ├── UserLogoutActionException.php
│   │   └── UserRegisterActionException.php
│   ├── Gates
│   │   └── AuthGates.php
│   ├── Requests
│   │   ├── UserLoginRequest.php
│   │   ├── UserRegisterMemberRequest.php
│   │   └── UserRegisterRequest.php
│   └── Routes
│       └── AuthRoutes.php
├── Category
│   ├── Controllers
│   │   └── CategoryResourceController.php
│   ├── Dtos
│   │   ├── CategoryCreateDto.php
│   │   ├── CategoryDeleteDto.php
│   │   ├── CategoryGetAllDto.php
│   │   ├── CategoryGetDto.php
│   │   └── CategoryUpdateDto.php
│   ├── Exceptions
│   │   └── CategoryRepositoryException.php
│   ├── Gates
│   │   └── CategoryGates.php
│   ├── Models
│   │   └── Category.php
│   ├── Repositories
│   │   └── CategoryRepository.php
│   ├── Requests
│   │   ├── CategoryCreateRequest.php
│   │   ├── CategoryDeleteRequest.php
│   │   ├── CategoryGetAllRequest.php
│   │   ├── CategoryGetRequest.php
│   │   └── CategoryUpdateRequest.php
│   ├── Resources
│   │   └── CategoryResource.php
│   └── Routes
│       └── CategoryResourceRoutes.php
├── Comment
│   ├── Controllers
│   │   └── CommentResourceController.php
│   ├── Dtos
│   │   ├── CommentCreateDto.php
│   │   ├── CommentDeleteDto.php
│   │   ├── CommentGetAllDto.php
│   │   ├── CommentGetDto.php
│   │   └── CommentUpdateDto.php
│   ├── Exceptions
│   │   └── CommentRepositoryException.php
│   ├── Gates
│   │   └── CommentGates.php
│   ├── Models
│   │   └── Comment.php
│   ├── Repositories
│   │   └── CommentRepository.php
│   ├── Requests
│   │   ├── CommentCreateRequest.php
│   │   ├── CommentDeleteRequest.php
│   │   ├── CommentGetAllRequest.php
│   │   ├── CommentGetRequest.php
│   │   └── CommentUpdateRequest.php
│   ├── Resources
│   │   └── CommentResource.php
│   └── Routes
│       └── CommentResourceRoutes.php
├── Media
│   ├── Action
│   │   ├── MediaCreateAction.php
│   │   └── MediaDeleteAction.php
│   ├── Controllers
│   │   └── MediaResourceController.php
│   ├── Dtos
│   │   ├── MediaCreateDto.php
│   │   ├── MediaDeleteDto.php
│   │   ├── MediaGetAllDto.php
│   │   ├── MediaGetDto.php
│   │   ├── MediaMetadataCreateDto.php
│   │   └── MediaUpdateDto.php
│   ├── Enums
│   │   └── MediaState.php
│   ├── Exceptions
│   │   └── MediaRepositoryException.php
│   ├── Gates
│   │   └── MediaGates.php
│   ├── Models
│   │   └── Media.php
│   ├── Repositories
│   │   └── MediaRepository.php
│   ├── Requests
│   │   ├── MediaCreateRequest.php
│   │   ├── MediaDeleteRequest.php
│   │   ├── MediaGetAllRequest.php
│   │   ├── MediaGetRequest.php
│   │   └── MediaUpdateRequest.php
│   ├── Resources
│   │   └── MediaResource.php
│   └── Routes
│       └── MediaResourceRoutes.php
├── Permission
│   ├── Controllers
│   │   └── PermissionResourceController.php
│   ├── Dtos
│   │   ├── PermissionGetAllDto.php
│   │   └── PermissionGetDto.php
│   ├── Exceptions
│   │   └── PermissionRepositoryException.php
│   ├── Gates
│   │   └── PermissionGates.php
│   ├── Models
│   │   └── Permission.php
│   ├── Repositories
│   │   └── PermissionRepository.php
│   ├── Requests
│   │   ├── PermissionGetAllRequest.php
│   │   └── PermissionGetRequest.php
│   ├── Resources
│   │   └── PermissionResource.php
│   └── Routes
│       └── PermissionResourceRoutes.php
├── Post
│   ├── Controllers
│   │   └── PostResourceController.php
│   ├── Dtos
│   │   ├── PostCreateDto.php
│   │   ├── PostDeleteDto.php
│   │   ├── PostGetAllDto.php
│   │   ├── PostGetDto.php
│   │   └── PostUpdateDto.php
│   ├── Enums
│   │   └── PostState.php
│   ├── Exceptions
│   │   └── PostRepositoryException.php
│   ├── Gates
│   │   └── PostGates.php
│   ├── Models
│   │   └── Post.php
│   ├── Repositories
│   │   └── PostRepository.php
│   ├── Requests
│   │   ├── PostCreateRequest.php
│   │   ├── PostDeleteRequest.php
│   │   ├── PostGetAllRequest.php
│   │   ├── PostGetRequest.php
│   │   └── PostUpdateRequest.php
│   ├── Resources
│   │   └── PostResource.php
│   └── Routes
│       └── PostResourceRoutes.php
├── PostReaction
│   ├── Controllers
│   │   └── PostReactionResourceController.php
│   ├── Dtos
│   │   ├── PostReactionCreateDto.php
│   │   ├── PostReactionDeleteDto.php
│   │   ├── PostReactionGetAllDto.php
│   │   ├── PostReactionGetDto.php
│   │   └── PostReactionUpdateDto.php
│   ├── Enums
│   │   └── PostReactionType.php
│   ├── Exceptions
│   │   └── PostReactionRepositoryException.php
│   ├── Gates
│   │   └── PostReactionGates.php
│   ├── Models
│   │   └── PostReaction.php
│   ├── Repositories
│   │   └── PostReactionRepository.php
│   ├── Requests
│   │   ├── PostReactionCreateRequest.php
│   │   ├── PostReactionDeleteRequest.php
│   │   ├── PostReactionGetAllRequest.php
│   │   ├── PostReactionGetRequest.php
│   │   └── PostReactionUpdateRequest.php
│   ├── Resources
│   │   └── PostReactionResource.php
│   └── Routes
│       └── PostReactionResourceRoutes.php
├── Role
│   ├── Actions
│   │   ├── RoleCreateAction.php
│   │   └── RoleUpdateAction.php
│   ├── Controllers
│   │   └── RoleResourceController.php
│   ├── Dtos
│   │   ├── RoleCreateDto.php
│   │   ├── RoleDeleteDto.php
│   │   ├── RoleGetAllDto.php
│   │   ├── RoleGetDto.php
│   │   └── RoleUpdateDto.php
│   ├── Exceptions
│   │   ├── RoleCreateActionException.php
│   │   ├── RoleRepositoryException.php
│   │   └── RoleUpdateActionException.php
│   ├── Gates
│   │   └── RoleGates.php
│   ├── Models
│   │   └── Role.php
│   ├── Repositories
│   │   └── RoleRepository.php
│   ├── Requests
│   │   ├── RoleCreateRequest.php
│   │   ├── RoleDeleteRequest.php
│   │   ├── RoleGetAllRequest.php
│   │   ├── RoleGetRequest.php
│   │   └── RoleUpdateRequest.php
│   ├── Resources
│   │   └── RoleResource.php
│   └── Routes
│       └── RoleResourceRoutes.php
├── Shared
│   ├── Base
│   │   ├── BaseAction.php
│   │   ├── BaseController.php
│   │   ├── BaseDto.php
│   │   ├── BaseFormRequest.php
│   │   └── BaseRepository.php
│   ├── Constants
│   │   └── Operator.php
│   ├── Contracts
│   │   ├── CatchExceptionInterface.php
│   │   ├── LoaderInterface.php
│   │   ├── LogExceptionInterface.php
│   │   └── RepositoryInterface.php
│   ├── Exceptions
│   │   └── FileSystemServiceException.php
│   ├── Helpers
│   │   ├── HttpResponseHelper.php
│   │   └── Result.php
│   ├── Services
│   │   └── FileSystemService.php
│   └── Traits
│       ├── Filterable.php
│       └── LogExceptionTrait.php
├── Tag
│   ├── Controllers
│   │   └── TagResourceController.php
│   ├── Dtos
│   │   ├── TagCreateDto.php
│   │   ├── TagDeleteDto.php
│   │   ├── TagGetAllDto.php
│   │   ├── TagGetDto.php
│   │   └── TagUpdateDto.php
│   ├── Exceptions
│   │   └── TagRepositoryException.php
│   ├── Gates
│   │   └── TagGates.php
│   ├── Models
│   │   └── Tag.php
│   ├── Repositories
│   │   └── TagRepository.php
│   ├── Requests
│   │   ├── TagCreateRequest.php
│   │   ├── TagDeleteRequest.php
│   │   ├── TagGetAllRequest.php
│   │   ├── TagGetRequest.php
│   │   └── TagUpdateRequest.php
│   ├── Resources
│   │   └── TagResource.php
│   └── Routes
│       └── TagResourceRoutes.php
└── User
    ├── Controllers
    │   └── UserResourceController.php
    ├── Dtos
    │   ├── UserCreateDto.php
    │   ├── UserDeleteDto.php
    │   ├── UserGetAllDto.php
    │   ├── UserGetDto.php
    │   └── UserUpdateDto.php
    ├── Enums
    │   ├── UserPermission.php
    │   ├── UserRole.php
    │   └── UserState.php
    ├── Exceptions
    │   └── UserRepositoryException.php
    ├── Gates
    │   └── UserGates.php
    ├── Models
    │   └── User.php
    ├── Repositories
    │   └── UserRepository.php
    ├── Requests
    │   ├── UserCreateRequest.php
    │   ├── UserDeleteRequest.php
    │   ├── UserGetAllRequest.php
    │   ├── UserGetRequest.php
    │   └── UserUpdateRequest.php
    ├── Resources
    │   └── UserResource.php
    └── Routes
        └── UserResourceRoutes.php


