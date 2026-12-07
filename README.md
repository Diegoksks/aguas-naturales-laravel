# Aguas naturales · Lago Calafquén

Prototipo de una campaña vecinal de Licán Ray, Chile, para apoyar una planta de tratamiento y proteger el lago Calafquén.

La portada ofrece la petición en español, inglés, portugués y francés. Cada navegador puede enviar una opinión y sumar un apoyo. El panel privado muestra el total y las opiniones registradas.

## Tecnologías

- **Laravel 13 y Blade** para las rutas, vistas, autenticación, validación y protección CSRF.
- **SQLite y Eloquent** para guardar las opiniones. Un identificador de navegador y una restricción única evitan contabilizar dos veces un mismo navegador mientras conserve su cookie.
- **CSS y recursos locales** para la interfaz adaptable a celulares y escritorio.

## Ejecutar en local

Necesitas PHP 8.3 o posterior con `pdo_sqlite` y Composer. Ejecuta estos comandos desde la raíz del proyecto.

```sh
composer install
php -r "is_file('.env') || copy('.env.example', '.env');"
php -r "is_file('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8081
```

Abre [la campaña](http://127.0.0.1:8081/). Para probar [el panel privado](http://127.0.0.1:8081/junta), abre otra terminal, ejecuta `php artisan tinker` y crea una cuenta en la base local con una contraseña generada al momento.

```php
$clave = Illuminate\Support\Str::password(24);
App\Models\User::create(['name' => 'Junta de prueba', 'email' => 'junta@ejemplo.test', 'password' => $clave]);
echo $clave;
```

Las pruebas automatizadas verifican el registro de una opinión, la deduplicación y el acceso al panel.

```sh
php artisan test
```
