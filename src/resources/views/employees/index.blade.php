<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de empleados</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }

        h1 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        caption {
            caption-side: top;
            text-align: left;
            font-weight: bold;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: #e9e9e9;
        }

        .mensaje {
            padding: 15px;
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
        }
    </style>
</head>
<body>

    <h1>Listado de empleados</h1>

    @if ($employees->isEmpty())
        <p class="mensaje">No hay empleados que cumplan el criterio.</p>
    @else
        <table>
            <caption>Total de registros: {{ $employees->count() }}</caption>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ $employee->emp_birth_date->age }}</td>
                        <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>