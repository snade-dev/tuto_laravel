<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Liste des catégories</h1>
    <table>
        <thead>
            <tr>
                <th>name</th>
                <th>price</th>
                <th>description</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->price }}</td>
                    <td>{{ $category->description }}</td>
                </tr>
            @endforeach
        </tbody>

    </table>
    <p>la date actuelle est : {{ $time->format('Y-m-d H:i:s') }}</p>
</body>

</html>