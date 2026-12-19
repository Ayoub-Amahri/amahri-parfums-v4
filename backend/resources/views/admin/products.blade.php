<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produits | AMAHRI Admin</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #151515;
            color: white;
            font-family: Arial, sans-serif;
        }

        header {
            padding: 20px 5%;
            background: #202020;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1, a { color: #c4a46d; }
        main { padding: 30px 5%; }

        details {
            background: #202020;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
        }

        summary {
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
        }

        .fields {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin: 25px 0;
        }

        label { display: block; }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            background: #292929;
            border: 1px solid #444;
            color: white;
            border-radius: 6px;
        }

        input[type="checkbox"] { width: auto; }

        button {
            background: #c4a46d;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .delete {
            background: #a12e2e;
            color: white;
            margin-top: 12px;
        }

        .success {
            background: #164a30;
            padding: 15px;
            border-radius: 8px;
        }

        .errors {
            background: #672626;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<header>
    <h1>AMAHRI</h1>
    <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
</header>

<main>

    <h2>Gestion des produits ({{ $products->count() }})</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @foreach([null, ...$products->all()] as $product)

        @php
            $isNew = $product === null;
            $editor = $isNew ? 'new' : (string) $product->id;
            $editing = old('editor') === $editor;

            $value = fn($field, $default = '') =>
                $editing ? old($field, $default) : $default;
        @endphp

        <details @if($editing) open @endif>

            <summary>
                @if($isNew)
                    + Ajouter un produit
                @else
                    {{ $product->name }} — {{ $product->price_30 }} DH
                @endif
            </summary>

            <form method="POST" enctype="multipart/form-data"
                action="{{ $isNew
                    ? route('admin.products.store')
                    : route('admin.products.update', $product) }}">

                @csrf

                @unless($isNew)
                    @method('PUT')

                    <input type="hidden" name="original_stock_30" value="{{ $product->stock_30 }}">
<input type="hidden" name="original_stock_50" value="{{ $product->stock_50 }}">
                @endunless

                <input type="hidden" name="editor" value="{{ $editor }}">

                <div class="fields">

                    <label>Nom
                        <input name="name" required
                            value="{{ $value('name', $product?->name) }}">
                    </label>

                    <label>Marque
                        <input name="brand" required
                            value="{{ $value('brand', $product?->brand) }}">
                    </label>

                    <label>Catégorie
                        <select name="category">
                            <option value="men"
                                @selected($value('category', $product?->category ?? 'men') === 'men')>
                                Homme
                            </option>
                            <option value="women"
                                @selected($value('category', $product?->category) === 'women')>
                                Femme
                            </option>
                        </select>
                    </label>

                    <label>Prix 30 ml
                        <input type="number" name="price_30" min="1" required
                            value="{{ $value('price_30', $isNew ? 25 : (int) $product->price_30) }}">
                    </label>

                    <label>Ancien prix 30 ml
                        <input type="number" name="old_price_30" min="1"
                            value="{{ $value('old_price_30', $product?->old_price_30 !== null ? (int) $product->old_price_30 : '') }}">
                    </label>

                    <label>Prix 50 ml
                        <input type="number" name="price_50" min="1" required
                            value="{{ $value('price_50', $isNew ? 45 : (int) $product->price_50) }}">
                    </label>

                    <label>Stock disponible 30 ml
    <input type="number" name="stock_30" min="0" max="999999" required
        value="{{ $value('stock_30', $product?->stock_30 ?? 0) }}">
</label>

<label>Stock disponible 50 ml
    <input type="number" name="stock_50" min="0" max="999999" required
        value="{{ $value('stock_50', $product?->stock_50 ?? 0) }}">
</label>

                   <label>Image existante
    <input name="image" list="images"
        placeholder="/images/products/sauvage.webp"
        value="{{ $value('image', $product?->image) }}">
</label>

<label>Importer une nouvelle image
    <input type="file" name="image_file"
        accept="image/jpeg,image/png,image/webp">
    <small>JPG, PNG ou WEBP — max 4 Mo</small>
</label>

                    <label>Badge
                        <input name="badge"
                            value="{{ $value('badge', $product?->badge) }}">
                    </label>

                    <label>Description
                        <textarea name="description" required>{{ $value('description', $product?->description) }}</textarea>
                    </label>

                    <label>Note de tête
                        <input name="top"
                            value="{{ $value('top', $product?->top) }}">
                    </label>

                    <label>Note de cœur
                        <input name="heart"
                            value="{{ $value('heart', $product?->heart) }}">
                    </label>

                    <label>Note de fond
                        <input name="base"
                            value="{{ $value('base', $product?->base) }}">
                    </label>

                    <label>
                        <input type="hidden" name="illustrative_image" value="0">
                        <input type="checkbox" name="illustrative_image" value="1"
                            @checked($value('illustrative_image', $product?->illustrative_image))>
                        Photo de référence
                    </label>

                </div>

                <button type="submit">
                    {{ $isNew ? 'Ajouter' : 'Enregistrer les modifications' }}
                </button>

            </form>

            @unless($isNew)
                <form method="POST"
                    action="{{ route('admin.products.destroy', $product) }}"
                    onsubmit="return confirm('Supprimer définitivement ce produit ?')">

                    @csrf
                    @method('DELETE')

                    <button class="delete" type="submit">Supprimer</button>

                </form>
            @endunless

        </details>

    @endforeach

    <datalist id="images">
        @foreach($products as $product)
            <option value="{{ $product->image }}">
        @endforeach
    </datalist>

</main>

</body>
</html>