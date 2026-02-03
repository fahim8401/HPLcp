# Modular Architecture Documentation

HPLpanel uses a modular architecture to allow easy extension and maintenance.

## Module Structure

Each module is located in `app/Modules/{ModuleName}` and follows this structure:

```
app/Modules/Database/
├── Controllers/      # Request handlers
├── Models/           # Eloquent models (optional)
├── Routes/
│   └── web.php       # Module-specific routes
├── Views/            # Blade templates
└── Services/         # Business logic
```

## Core Modules

### 1. Database Server Management
- **Path**: `app/Modules/Database`
- **Features**:
  - Add/Remove Database Servers (MySQL, MariaDB, PostgreSQL)
  - Monitor Server Status
  - Create/Delete Databases
  - Manage Database Users

### 2. PHP Controller Management
- **Path**: `app/Modules/PHP`
- **Features**:
  - Manage PHP Versions
  - Install/Toggle Extensions
  - Configure php.ini settings (via UI)

## Creating a New Module

1. Create the directory structure in `app/Modules/NewModule`.
2. Create a `Routes/web.php` file defining your routes.
3. Create Controllers in `Controllers/` directory.
4. `ModuleServiceProvider` will automatically load your routes and views if they follow the convention.

## Backend Integration

The frontend communicates with the `paneld` daemon for system operations.
- **Action Dispatch**: Use `$this->daemon->execute('action.name', $params)` in your controllers.
- **Action Registration**: Register new actions in `paneld/main.go` and implement them in `paneld/internal/actions/`.
