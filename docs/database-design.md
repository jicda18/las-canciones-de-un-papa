# Diseño de Base de Datos - Las Canciones de un Papá

## 1. Diagrama de Relaciones (ERD)

```mermaid
erDiagram
    RELEASES ||--o{ TRACKS : "contiene"
    RELEASES ||--o{ LINKS : "tiene"
    TRACKS ||--o{ LINKS : "puede tener"
    STORES ||--o{ LINKS : "provee"

    RELEASES {
        bigint id PK
        string title
        string slug "index"
        string cover_path
        date release_date
        string smart_link_url "nullable, Smart Link URL externo"
        text description
        timestamps created_at
        timestamps updated_at
    }

    TRACKS {
        bigint id PK
        bigint release_id FK "cascadeOnDelete"
        string title
        string slug "index"
        string cover_path "nullable"
        integer duration "segundos"
        text description
        integer position
        timestamps created_at
        timestamps updated_at
    }

    STORES {
        bigint id PK
        string name "Spotify, Apple Music, etc"
        string logo_path
        integer position "default 0"
        timestamps created_at
        timestamps updated_at
    }

    LINKS {
        bigint id PK
        bigint store_id FK "cascadeOnDelete"
        string linkable_type "App Models Release o Track"
        bigint linkable_id "ID de Release o Track"
        string url
        integer position "default 0"
        timestamps created_at
        timestamps updated_at
    }

    USERS {
        bigint id PK
        string name
        string username "unique"
        string email "unique"
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        timestamps created_at
        timestamps updated_at
    }
```

## 2. Detalle de Tablas

### 2.1. Releases

- `type` no se almacena — se calcula dinámicamente según la cantidad de tracks (`> 1` = album, `<= 1` = single).
- `cover_path` es nullable; el modelo devuelve un logo por defecto vía el accessor `cover`.
- `smart_link_url` es nullable; se usa para direccionar externamente cuando está disponible.

### 2.2. Tracks

- Pertenece a un Release con `cascadeOnDelete`.
- `slug` indexado para URLs amigables.
- `cover_path` nullable; el accessor `cover` devuelve logo por defecto si no hay URL válida.
- `description` es texto libre nullable.

### 2.3. Stores

- Centraliza nombres y logos de plataformas (Spotify, Apple Music, Tidal, etc.).
- `position` controla el orden de visualización (default 0).

### 2.4. Links (Polimórfica)

- Relación **polimórfica** (`linkable_id`, `linkable_type`) que permite apuntar tanto a un Release como a un Track.
- `store_id` con `cascadeOnDelete` — si se elimina la tienda, se eliminan sus links.
- `position` controla el orden específico para cada release/track (default 0).

### 2.5. Users

- Incluye `username` único además del `email`.
- Soporte para verificación de email (`email_verified_at`).
- Autenticación con 2FA vía Fortify (columnas en migración separada).

## 3. Lógica de Negocio

- **Tipo de Release**: Calculado dinámicamente — un release con más de 1 track es "album", con 1 o menos es "single". Se puede filtrar con el scope `ofType('album')` o `ofType('single')`.
- **Smart Link Logic**: Se muestra un botón de redirección apuntando a `smart_link_url` cuando la lista de enlaces de tiendas esté vacía.
- **Cover Fallback**: Los accessors `cover` en Release, Track y `logo` en Store devuelven `asset('images/logo.png')` cuando el path no es una URL válida.
