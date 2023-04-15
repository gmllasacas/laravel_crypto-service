# Mecanismo criptográfico

![PHP](https://img.shields.io/badge/PHP-8.1-777BB4?style=flat&logo=php&logoColor=white)
![Lumen](https://img.shields.io/badge/Lumen-8.3-E74430?style=flat&logo=lumen&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat&logo=docker&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-9.6-3C9CD7?style=flat&logo=phpunit&logoColor=white)

[English](README.md) | Español

> **Nota:** Este proyecto fue desarrollado como un reto técnico para una postulación laboral.

Una API REST ligera en Laravel Lumen que procesa una cadena de entrada y calcula números de Fibonacci de precisión arbitraria para índices altos (`70` a `100`) usando memoización y `bcmath`.

Esta aplicación utiliza:
- Docker
- Docker compose
- Composer
- Laravel Lumen

## Instalación
- Clonar el repositorio:
```bash
git clone https://github.com/gmllasacas/crypto_service.git
```
- Luego, entrar a la carpeta creada:
```bash
cd crypto_service
```
- Copiar el archivo de entorno:
```bash
cp .env.example .env
```
- Construir e iniciar el contenedor:
```bash
docker compose up --build
```

## Uso
Hay un endpoint abierto disponible en la API:
- GET http://localhost:8000/api/process/{information}

Donde `information` es un parámetro de tipo cadena, el endpoint devuelve una estructura similar a:
```JSON
{
    "information": "information",
    "execution_time": "0.04887580871582 ms",
    "results": [
        {
            "70": "190392490709135"
        },
        ...
        {
            "99": "218922995834555169026"
        }
    ]
}
```
La respuesta incluye el tiempo de ejecución en milisegundos y los resultados de cada número.

## Explicación
El problema de usar la función Fibonacci original es que en cada llamada la función tiene que recalcular los resultados, lo que generaba mucha redundancia.

### Complejidad Temporal: O(2^n)
La función original se llama recursivamente dos veces con `n-1` y `n-2` como parámetros de entrada. Como resultado, el número de llamadas a la función crece exponencialmente con `n`.

### Complejidad Espacial: O(n)
La función original usa la pila de llamadas para hacer seguimiento de las llamadas recursivas. La profundidad máxima de la pila es igual a `n`, que es el parámetro de entrada. La complejidad espacial escala linealmente con el tamaño de la entrada.

## Solución
Una optimización para la complejidad temporal de la función es usar memoización para evitar llamadas redundantes. La memoización consiste en almacenar los resultados de llamadas anteriores en un mecanismo tipo caché, para reutilizarlos en lugar de recalcularlos. Esto reduce significativamente el número de llamadas y mejora el rendimiento al disminuir la complejidad temporal.

En esta API, la memoización se implementa mediante un arreglo en la clase:
```php
/**
 * @var array<int, string> $cache
 */
protected $cache = [
    0 => '0',
    1 => '1',
];
```
Esto mejoró el tiempo de respuesta del endpoint de varios segundos o timeouts a milisegundos al calcular el resultado con números altos.

### Complejidad Temporal: O(n)
Dado que cada llamada recursiva calcula la suma de los dos números anteriores en la secuencia, el número de llamadas recursivas es proporcional a `n`. La complejidad temporal de la nueva función Fibonacci es ahora O(n).

### Complejidad Espacial: O(n)
La complejidad espacial sigue siendo la misma.

## Pruebas
- Ejecutar las pruebas dentro del contenedor:
```bash
vendor/bin/phpunit
```
- Ejecutar pruebas manuales haciendo una petición GET al endpoint:
```bash
http://localhost:8000/api/process/information_to_test
```
