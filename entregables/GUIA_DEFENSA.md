# Guia de defensa NutriTrack

## Que hace el sistema

NutriTrack permite que cada usuario registre alimentos consumidos, controle calorias y macronutrientes, configure un perfil nutricional y revise reportes personalizados.

## Como funciona el login

El login usa la tabla `usuario`. Busca el correo, compara la contrasena del formulario contra `usuario.contrasena` y guarda en sesion `id_usuario`, `nombre`, `correo` y `rol`.

Si el correo es `admin@nutritrack.com`, la sesion queda como `rol=admin` y redirige a `/admin/dashboard`.

## Como se protege una ruta

El middleware `CheckAuthNutriTrack` verifica si existe `session('id_usuario')`. Si no existe, redirige a `/login`. Las rutas internas usan ese middleware.

Tambien existen `CheckAdminNutriTrack` para el panel ejecutivo y `CheckUserNutriTrack` para impedir que el administrador entre a modulos personales como perfil, consumo, alimentos o comidas.

## CRUD principal

El CRUD principal es `registro_consumo`, porque representa el servicio central del SaaS: registrar alimentos diarios por usuario.

## Como se calculan las calorias

La tabla `alimento` guarda nutrientes por `porcion_gramos`. La tabla `registro_consumo` guarda `cantidad_gramos`. La formula es:

```text
nutriente_total = alimento.nutriente * registro_consumo.cantidad_gramos / alimento.porcion_gramos
```

## Como se relacionan las tablas

- `usuario` 1 a 1 `perfil_nutricional`
- `usuario` 1 a N `registro_consumo`
- `categoria_alimento` 1 a N `alimento`
- `alimento` 1 a N `registro_consumo`

## Que parte cumple con SaaS

Cada usuario inicia sesion y ve sus propios datos: perfil, consumos, dashboard, reportes y recomendaciones. La informacion se separa por `id_usuario`.

El administrador ejecutivo no ve comidas ni registros personales; solo ve numeros globales del sistema.

## Que mostrar durante la defensa

1. Landing page.
2. Login admin y panel ejecutivo.
3. Login con usuario de prueba.
4. Dashboard personalizado.
5. CRUD de alimentos o categorias.
6. Registro de consumo.
7. Perfil nutricional.
8. Reportes.
9. Recomendaciones.
10. Diagrama ER.
