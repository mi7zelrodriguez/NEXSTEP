# NEXSTEP

Tienda en línea de zapatillas hecha con Laravel 12. Permite explorar el catálogo, comprar como invitado o con cuenta, y administrar productos y pedidos desde un panel.

Proyecto individual de [Mitzel Rodriguez](https://github.com/mi7zelrodriguez), estudiante de Ingeniería de Sistemas e Informática en la Universidad Nacional del Santa.

## Funcionalidades

**Tienda**
- Catálogo con filtros, orden y tallas con stock propio.
- Carrito persistente en base de datos. Si el invitado inicia sesión, su carrito pasa a su cuenta.
- Compra con cupones de descuento, costo de envío, impuestos y confirmación del pedido.
- Pago **simulado**: no se conecta con ninguna pasarela real.

**Cuenta de cliente**
- Registro e inicio de sesión con límite de intentos.
- Lista de deseos e historial de pedidos.

**Panel de administración**
- Resumen de ingresos, pedidos pendientes y variantes con poco stock.
- Gestión de productos y cambio de estado de los pedidos.

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Eloquent |
| Frontend | Blade, JavaScript, CSS, Tailwind CSS 4, Vite 7 |
| Base de datos | MySQL o SQLite, con migraciones y datos de ejemplo |

## Arquitectura

El proyecto sigue MVC y separa la lógica de negocio de los controladores:

```text
app/
├── Http/           Controladores, validación de formularios y middleware
├── Services/       Carrito, precios, compra e inventario
├── Repositories/   Interfaces y su implementación con Eloquent
├── DTOs/           Datos que reciben las vistas
├── Policies/       Reglas de autorización
└── Models/         Modelos y relaciones
```

Decisiones principales:

- **Compra en una transacción.** El pedido, sus detalles y el descuento de stock se guardan juntos; si algo falla, no queda nada a medias.
- **Bloqueo de stock.** La fila de la variante se bloquea al vender (`lockForUpdate`) y cada movimiento queda en un historial.
- **Copia de precios.** El pedido guarda el nombre y el precio del momento, así que un cambio posterior en el producto no lo altera.
- **Repositorios con interfaces.** Los servicios dependen de contratos, no de Eloquent directamente.

## Instalación

Necesitas PHP 8.2 o superior, Composer y Node.js 20.19 o superior.

```bash
git clone https://github.com/mi7zelrodriguez/NEXSTEP.git
cd NEXSTEP
composer install
npm install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan migrate --seed
```

Por defecto usa SQLite. Si Laravel pregunta si quieres crear el archivo de la base de datos, responde que sí. Para usar MySQL, crea una base de datos vacía y cambia esto en `.env` antes de migrar:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexstep
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

Inicia la aplicación con dos terminales:

```bash
php artisan serve
```

```bash
npm run dev
```

Luego abre <http://127.0.0.1:8000>.

### Cuentas de prueba

Las crean los datos de ejemplo y son solo para uso local.

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@nexstep.com` | `admin123` |
| Cliente | `cliente@demo.com` | `cliente123` |

El panel está en `/admin`.

## Pendiente

- Pruebas automatizadas de la compra y el inventario.
- Validar el cupón antes de enviar el pedido; hoy se valida al confirmarlo.
- Integrar una pasarela de pago real.
- Publicar una demo en línea.
