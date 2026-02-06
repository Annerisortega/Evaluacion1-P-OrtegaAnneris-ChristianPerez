# Universidad UPTA “FEDERICO BRITO FIGUEROA”
## PNF: INFORMÁTICA T1-S1

## Evaluación 1 – Paradigmas de Programación II (Laravel 12)

### Integrantes
- **ORTEGA ANNERIS** – C.I: 27.240.845  
- **CHRISTIAN PEREZ** – C.I: 31.704.996  

### Enunciado seleccionado  
**Gimnasio – Gestión de Suscripciones**

---

## Descripción del Proyecto

Aplicación web desarrollada en **Laravel 12**, siguiendo el **patrón MVC (Modelo–Vista–Controlador)**.  
El sistema permite la **gestión de clientes y suscripciones de un gimnasio**, utilizando:

- Migraciones para la creación de tablas
- Modelos Eloquent
- Controladores
- Vistas Blade
- Conexión a base de datos

---

## Tecnologías Utilizadas

- PHP 8.3
- Laravel 12
- Composer
- Base de datos xampp mysql (activar mysql en xampp y abrir en el boton admin)
- Blade Templates

---

## Requisitos Previos

Antes de ejecutar el proyecto, el equipo debe tener instalado:

- PHP 8.2 o superior
- Composer
- Laravel 12
- XAMPP
- Git (opcional, para clonar el repositorio)

---

## Instrucciones para Ejecutar el Proyecto


## 1. Clonar el repositorio


git clone https://github.com/Annerisortega/Evaluacion1-P-OrtegaAnneris-ChristianPerez.git


Entrar a la carpeta del proyecto:

cd Evaluacion1-P-OrtegaAnneris-ChristianPerez

## 2. Instalar dependencias de Laravel
composer install


## 3. Crear archivo de entorno

Copiar el archivo de configuración base:

cp .env.example .env

## 4. Configurar la base de datos


MySQL

Configurar en el archivo .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym_homework
DB_USERNAME=root
DB_PASSWORD=


Crear la base de datos previamente en phpMyAdmin.

## 5. Generar la clave de la aplicación
php artisan key:generate

## 6. Ejecutar migraciones (y seeders si aplica)
php artisan migrate

## 7. Iniciar el servidor de desarrollo
php artisan serve


## 8. Acceder desde el navegador

Abrir en el navegador:

http://127.0.0.1:8000

Funcionalidades Implementadas

Registro de clientes

Gestión de suscripciones

Uso de controladores y modelos

Vistas Blade

Migraciones para estructura de base de datos

Observaciones

Este proyecto fue desarrollado como parte de la Evaluación 1 de la asignatura Paradigmas de Programación II, cumpliendo con los requisitos solicitados por el Prof. Ing Elias Vargas