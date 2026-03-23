# 🎵 Las Canciones de un Papá

> Un proyecto de música infantil en español que transforma canciones inventadas por un papá en canciones reales para compartir con el mundo.

Música generada por IA que celebra la paternidad, la calidez familiar y la cercanía del corazón.

## 🚀 Características

- **🎼 Catálogo de Lanzamientos**: Explora álbumes y singles organizados por fecha
- **🎵 Biblioteca de Canciones**: Accede a todas las canciones disponibles con paginación
- **🔗 Enlaces de Distribución**: Acceso directo a plataformas de música (Spotify, Apple Music, YouTube, etc.)
- **💫 Interfaz Moderna**: Diseño responsivo con soporte para dark mode
- **⚡ Paginación Eficiente**: Navegación fluida con Anterior/Siguiente
- **📱 Mobile First**: Completamente optimizado para dispositivos móviles
- **🎨 Diseño Profesional**: Colores personalizados y animaciones fluidas

## 💻 Stack Tecnológico

### Backend

- **PHP 8.4**: Lenguaje de programación
- **Laravel 13**: Framework web moderno
- **Livewire 4**: Componentes reactivos sin JavaScript
- **Laravel Octane**: Server de aplicación performante
- **Laravel Fortify**: Autenticación headless

### Frontend

- **Tailwind CSS 4**: Utilidades CSS modernas
- **Flux UI 2**: Componentes UI para Livewire
- **Alpine.js**: Interactividad minimalista
- **Vite**: Construtor de activos rápido

### Base de Datos

- **MySQL/PostgreSQL**: Almacenamiento relacional
- **Eloquent ORM**: Manejo de datos en PHP

### Herramientas de Desarrollo

- **Pest 4**: Testing PHP elegante
- **Laravel Pint**: Formateador de código
- **Laravel Sail**: Entorno Docker

## 📋 Requisitos

- PHP 8.4+
- Composer
- Node.js 24+
- yarn
- Base de datos (PostgreSQL 18+)

## 🔧 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/LasCancionesDeUnPapa.git
cd LasCancionesDeUnPapa
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias Node

```bash
npm install
# o
yarn install
```

### 4. Configurar archivo .env

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configurar base de datos

```bash
# Editar .env con tus credenciales de base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=las_canciones_de_un_papa
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Ejecutar migraciones

```bash
php artisan migrate
php artisan migrate:fresh --seed  # Incluye datos de ejemplo
```

### 7. Compilar activos

```bash
npm run build
# o para desarrollo con watch
npm run dev
```

### 8. Iniciar servidor

```bash
php artisan serve
# La aplicación estará disponible en http://localhost:8000
```

## 📖 Uso

### Páginas Principales

- **Home** `/` - Página principal con últimos lanzamientos
- **Lanzamientos** `/lanzamientos` - Galería completa de álbumes y singles
- **Canciones** `/canciones` - Listado completo de todas las canciones
- **Donde Escuchar** `/#listen` - Plataformas de distribución (en home)

### Panel de Administración

- **Dashboard** `/admin/dashboard` - Área administrativa (requiere autenticación)

## 🗂️ Estructura del Proyecto

```
LasCancionesDeUnPapa/
├── app/
│   ├── Livewire/              # Componentes Livewire
│   │   ├── ReleasesList.php
│   │   └── TracksList.php
│   ├── Models/
│   │   ├── Release.php        # Modelo de lanzamientos
│   │   ├── Track.php          # Modelo de canciones
│   │   ├── Store.php          # Plataformas de música
│   │   └── Link.php           # Enlaces de distribución
│   ├── Http/Controllers/
│   ├── Providers/
│   └── Actions/               # Acciones Fortify
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php       # Layout admin
│   │   │   ├── auth.blade.php      # Layout auth
│   │   │   └── public.blade.php    # Layout público
│   │   ├── components/
│   │   │   └── release-card.blade.php  # Tarjeta de lanzamiento
│   │   ├── livewire/
│   │   │   ├── releases-list.blade.php
│   │   │   └── tracks-list.blade.php
│   │   ├── welcome.blade.php       # Página principal
│   │   ├── lanzamientos.blade.php  # Galería de releases
│   │   └── canciones.blade.php     # Listado de canciones
│   ├── css/
│   │   └── app.css            # Estilos Tailwind
│   └── js/
│       └── app.js             # Punto de entrada JavaScript
├── database/
│   ├── migrations/            # Esquema de BD
│   ├── factories/             # Model factories
│   └── seeders/              # Semillas de datos
├── routes/
│   ├── web.php               # Rutas web
│   ├── settings.php          # Rutas settings
│   └── console.php           # Comandos artisan
├── tests/
│   ├── Feature/              # Test de características
│   └── Unit/                 # Test unitarios
├── config/                   # Configuración
├── docs/
│   ├── architecture.md       # Arquitectura del sistema
│   ├── database-design.md    # Diseño de BD
│   └── SRS.md               # Requisitos del sistema
└── public/                   # Archivos públicos
    ├── logo.png             # Logo del proyecto
    └── build/               # Activos compilados

```

## 🗃️ Modelos de Datos

### Release (Lanzamiento)

```php
- id: integer
- title: string
- slug: string
- cover_path: string
- release_date: date
- description: text
- smart_link_url: string
- created_at: timestamp
- updated_at: timestamp
```

### Track (Canción)

```php
- id: integer
- release_id: integer
- title: string
- slug: string
- cover_path: string
- duration: integer
- description: text
- position: integer
- created_at: timestamp
- updated_at: timestamp
```

### Store (Plataforma)

```php
- id: integer
- name: string
- logo_path: string
- position: integer
- artist_url: string
- created_at: timestamp
- updated_at: timestamp
```

### Link (Enlace de Distribución)

```php
- id: integer
- store_id: integer
- linkable_id: integer
- linkable_type: string (Release, Track)
- url: string
- position: integer
- created_at: timestamp
- updated_at: timestamp
```

## ⚙️ Configuración

### Variables de Entorno Importantes

```env
APP_NAME="Las Canciones de un Papá"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=las_canciones_de_un_papa
DB_USERNAME=usuario
DB_PASSWORD=contraseña

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_password
```

### Colores del Tema

El proyecto utiliza un esquema de colores personalizado:

```css
/* Colores Primarios */
--brand-700: #5d4037 (Marrón) --brand-950: #0a0a0a (Negro profundo)
    /* Colores Secundarios */ --primary: #e67e22 (Naranja/Oro)
    --forest-500: #455a64 (Verde oscuro) --forest-600: #2e7d32 (Verde)
    /* Neutros */ --paper-100: #fdfcf0 (Crema) --ink-900: #2c3e50 (Gris oscuro);
```

## 🧪 Testing

### Ejecutar tests

```bash
# Todos los tests
php artisan test

# Tests compactos (salida minimalista)
php artisan test --compact

# Tests específicos
php artisan test --filter=ReleaseTest

# Con cobertura
php artisan test --coverage
```

### Crear nuevos tests

```bash
php artisan make:test Feature/ReleaseTest
php artisan make:test Unit/ReleaseModelTest --unit
```

## 🚀 Despliegue

### Producción

1. **Servidor**: Configurar servidor web (Nginx/Apache)
2. **SSL**: Instalar certificado SSL
3. **Base de datos**: Crear base de datos en producción
4. **Migraciones**: Ejecutar `php artisan migrate --force`
5. **Compilar**: Ejecutar `npm run build`
6. **Cache**:
    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

### Con Docker (Laravel Sail)

```bash
# Iniciar contenedores
./vendor/bin/sail up

# Ejecutar migraciones
./vendor/bin/sail artisan migrate

# Detener contenedores
./vendor/bin/sail down
```

## 🛠️ Comandos Útiles

```bash
# Crear modelo con migración y factory
php artisan make:model Release -mf

# Rotar logs
php artisan logs:rotate

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Optimizar
php artisan optimize
php artisan optimize:clear

# Tinker (REPL interactivo)
php artisan tinker

# Listar rutas
php artisan route:list

# Generar clave de aplicación
php artisan key:generate
```

## 📱 Características Responsive

El proyecto es completamente responsivo con breakpoints Tailwind:

- **Mobile**: < 640px
- **Tablet**: 640px - 1024px
- **Desktop**: > 1024px

Todas las páginas se adaptan automáticamente al tamaño de pantalla.

## 🌙 Dark Mode

El proyecto incluye soporte completo para dark mode:

- Toggle automático basado en preferencia del sistema
- Toggle manual mediante controles en la UI
- Todos los colores tienen variantes `dark:`
- Transiciones suaves

## 🔐 Seguridad

- CSRF protection en todos los formularios
- Rate limiting en endpoints
- Sanctum para API tokens
- Fortify para autenticación
- Encriptación de contraseñas

## 📝 Convenciones de Código

### PHP

- PSR-12 (Laravel Pint)
- Type hints explícitos
- Constructor property promotion
- Métodos cortos y enfocados

### Blade

- Componentes reutilizables
- Props con tipos
- Indentación consistente

### CSS

- Tailwind CSS utilities
- Nombres de clases semánticas
- Mobile-first approach

## 🤝 Contribución

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama (`git checkout -b feature/AmazingFeature`)
3. Commit cambios (`git commit -m 'Add AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver archivo `LICENSE` para más detalles.

## 👨‍💼 Autor

**Las Canciones de un Papá** - Un proyecto de música infantil en español

## 📞 Soporte

Para soporte, reportar bugs o sugerir features, por favor abre un issue en el repositorio.

---

**Nota**: Cada canción es una historia. Cada ritmo, un latido del corazón. ❤️
