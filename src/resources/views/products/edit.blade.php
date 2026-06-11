<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
</head>
<body>

    <h1>Editar producto</h1>

    @if ($errors->any())
        <div style="color: red;">
            <p>Revisa los errores del formulario:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Nombre:</label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}">
            @error('name')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror   
        </p>

        <p>
            <label for="description">Descripción:</label><br>
            <textarea name="description" id="description">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="price">Precio:</label><br>
            <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $product->price) }}">
            @error('price')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="stock">Stock:</label><br>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}">
            @error('stock')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror   
        </p>

        <button type="submit">Actualizar producto</button>
    </form>

    <p>
        <a href="{{ route('product.index') }}">Volver al listado</a>
    </p>

</body>
</html>