# Reto Técnico -- Sistema en Symfony 1.4

## Descripción del proyecto

Este proyecto fue desarrollado como respuesta al reto técnico propuesto.
La aplicación consiste en un sistema web construido con **Symfony 1.4 y
PHP 5.3** ejecutado sobre **XAMPP**, cumpliendo el requerimiento
principal de implementar **tres CRUDs relacionados** y una **vista que
consume una API pública**.

El sistema demuestra el manejo de arquitectura MVC propia de Symfony
1.4, relaciones entre entidades mediante Doctrine ORM y la integración
de servicios externos mediante consumo de API.

------------------------------------------------------------------------

## Funcionalidades implementadas

### 1. CRUDs relacionados

Se implementaron tres módulos principales:

-   **Médicos**
-   **Pacientes**
-   **Citas**

Relaciones implementadas:

-   Un **Paciente** puede tener múltiples **Citas**
-   Un **Médico** puede atender múltiples **Citas**
-   Cada **Cita** pertenece a un **Paciente** y a un **Médico**

La persistencia de datos se maneja mediante **Doctrine ORM** con base de
datos **MySQL**.

------------------------------------------------------------------------

### 2. Consumo de API pública

Se desarrolló una vista que consume la **API pública de TVMaze**,
permitiendo:

-   Listar series de televisión
-   Buscar series por nombre
-   Consultar el detalle de una serie específica
-   Visualizar información adicional como géneros, reparto y
    calificación

Esta funcionalidad demuestra la integración de **servicios externos
dentro de Symfony 1.4**.

------------------------------------------------------------------------

### 3. Características adicionales implementadas

Con el objetivo de sumar puntos adicionales en la prueba se
implementaron:

-   **Paginación** utilizando `sfDoctrinePager`
-   **Validaciones** mediante formularios nativos de Symfony 1.4
-   **Bootstrap 5** para diseño responsivo
-   **Bootstrap Icons** para mejorar la interfaz
-   **Navegación lateral** para facilitar el acceso a los módulos

------------------------------------------------------------------------

## Tecnologías utilizadas

-   Symfony 1.4
-   PHP 5.3
-   Doctrine ORM
-   MySQL
-   XAMPP
-   Bootstrap 5
-   Bootstrap Icons
-   API TVMaze

------------------------------------------------------------------------

## Estructura general del sistema

El proyecto sigue la estructura clásica de Symfony 1.4:

-   `apps/` → Controladores y vistas
-   `config/` → Configuración del framework
-   `lib/` → Modelos y lógica de negocio
-   `web/` → Archivos públicos
-   `data/` → Fixtures y configuración de base de datos

------------------------------------------------------------------------

## Requisitos para ejecutar el proyecto

-   PHP 5.3
-   Apache
-   MySQL
-   XAMPP o entorno compatible con PHP 5.3
-   Navegador web moderno

------------------------------------------------------------------------

## Autor

**Eimer Santiago**\
Desarrollador de Software

------------------------------------------------------------------------

Este proyecto fue desarrollado como parte de una prueba técnica para
demostrar habilidades en desarrollo web con frameworks PHP, manejo de
bases de datos relacionales e integración con APIs externas.
