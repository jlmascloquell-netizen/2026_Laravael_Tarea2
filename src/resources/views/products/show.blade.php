<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del producto</title>
</head>
<body>

    <h1>Detalle del producto</h1>

    <p>
        <strong>ID:</strong>
        {{ $product->id }}
    </p>

    <p>
        <strong>Nombre:</strong>
        {{ $product->name }}
    </p>

    <p>
        <strong>Descripción:</strong>
        {{ $product->description }}
    </p>

    <p>
        <strong>Precio:</strong>
        {{ $product->price }} €
    </p>

    <p>
        <strong>Stock:</strong>
        {{ $product->stock }}
    </p>

    <p>
        <a href="{{ route('product.edit', $product) }}">Editar producto</a>
    </p>

    <p>
        <a href="{{ route('product.index') }}">Volver al listado</a>
    </p>

</body>
</html>