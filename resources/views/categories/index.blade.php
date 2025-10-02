<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            margin-bottom: 1rem;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    
    <form action="{{ route('store') }}" method="POST">
        <h1>Formulaire des catégories</h1>
        @csrf
        <div>
            <label for="name">Nom</label>
            <input type="text" name="name" id="name" class="@error('name') is-invalid @enderror" value="{{ old('name') }}" >
            @error('name')
                <div style="color: red;" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="price">Prix</label>
            <input type="text" name="price" id="price" class="@error('price') is-invalid @enderror" value="{{ old('price') }}" >
            @error('price')
                <div style="color: red;" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="description">Description</label>
            <textarea name="description" id="description" class="@error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')
                <div style="color: red;" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Submit</button>
    </form>
</body>

</html>