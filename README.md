# php-web

La web en PHP de la serie **Producción reproducible con NixOS**. Es solo un directorio de archivos: en producción vive en el `/nix/store`, de solo lectura, así que nadie puede modificarlo aunque comprometa PHP.

| Ruta | Qué hace |
|---|---|
| `/health` | `{"status":"ok"}`: lo usan el health check y el rollout |
| `/` | Una página HTML simple |

## Cómo llega a producción

Este repo entrega **solo el paquete**. Dónde y cómo se ejecuta lo decide [nixprod-lab/infra](https://github.com/nixprod-lab/infra): el usuario, el contenedor, la red y los secretos.

```mermaid
flowchart LR
    push[push a main] --> ci[CI: nix flake check]
    ci -->|verde| d[aviso a infra]
    d --> pr["PR en infra:<br/>nix flake update php-web"]
    pr -->|CI + merge| comin[comin despliega<br/>sin caída]
```

Para el aviso, el repo necesita el secreto `INFRA_DISPATCH_TOKEN`: un token de grano fino que solo tenga acceso a `nixprod-lab/infra`, con permiso **Contents: Read and write**. GitHub exige ese permiso para `repository_dispatch`, así que en infra la rama `main` tiene que estar protegida: merge solo por PR y con el CI en verde. Con eso, el token puede pedir un PR pero no desplegar.

## Desarrollar

```bash
nix develop
php -l public/index.php
```

```bash
nix flake check   # lo mismo que corre el CI
```
