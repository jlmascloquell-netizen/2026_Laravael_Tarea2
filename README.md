# 2026_Laravael Tareas
# Tarea 2, Publicada la tarea en la rama principal con las opciones de despliegue del entorno.
# Tarea 3, subida en una rama secundaria

# API REST de Products

## Descripción

Esta práctica implementa una API REST en Laravel para gestionar productos.

## Rutas disponibles

| Método | Ruta | Descripción |
|---|---|---|
| GET | /api/products | Lista todos los productos |
| POST | /api/products | Crea un nuevo producto |
| GET | /api/products/{id} | Muestra un producto concreto |
| PUT/PATCH | /api/products/{id} | Actualiza un producto |
| DELETE | /api/products/{id} | Elimina un producto |

## URL base

http://localhost:8080

## Ejemplo de creación

POST /api/products

```json
{
    "name": "Ratón inalámbrico",
    "description": "Ratón inalámbrico ergonómico con conexión USB.",
    "price": 24,
    "stock": 30
}