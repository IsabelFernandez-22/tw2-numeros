# Generador de Números Aleatorios

Aplicación PHP orientada a objetos que genera N números aleatorios y los muestra en una tabla con estadísticas.

## Requisitos

- Docker + docker-compose
- Puerto 8082 mapeado

## Instalación

1. Colocar esta carpeta en `./html/noo/` del proyecto con docker-compose.yml
2. Ejecutar `docker-compose up -d`
3. Abrir http://localhost:8082/noo/

## Uso

1. Ingresar valor de N (1-1000)
2. (Opcional) Definir rango mínimo y máximo
3. Click en "Generar"
4. Ver tabla con números aleatorios y estadísticas

## Notas

- PHP 7.4 compatible
- Sin Composer - usa require_once
- Patrón PRG para evitar reenvío de formulario
- Validación server-side
- Salida HTML escapada para seguridad
