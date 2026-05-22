<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品情報編集画面</title>
   <link rel="stylesheet" href="{{ asset('css/vending_machine.css') }}">
</head>

<body>

    <h1>商品情報編集</h1>

    <form action="{{ route('product.update', ['id' => $product->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>商品情報ID：</label>
            <span>{{ $product->id }}</span>
        </div>
        <br>

        <div>
            <label for="editName">商品名＊：</label>
            <input type="text" id="editName" name="name" value="{{ $product->product_name }}" required>
        </div>
        <br>

        <div>
            <label for="editCompany">メーカー＊：</label>
            <select id="editCompany" name="company_id" required>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" {{ $product->company_id == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="editPrice">価格＊：</label>
            <input type="number" id="editPrice" name="price" value="{{ $product->price }}" required> 円
        </div>
        <br>

        <div>
            <label for="editStock">在庫数＊：</label>
            <input type="number" id="editStock" name="stock" value="{{ $product->stock }}" required> 個
        </div>
        <br>

        <div>
            <label for="editComment">コメント：</label><br>
            <textarea id="editComment" name="comment" rows="4" cols="40">{{ $product->comment }}</textarea>
        </div>
        <br>

        <div>
            <label for="editImage">商品画像：</label>
            <input type="file" id="editImage" name="image" accept="image/*">
            @if ($product->img_path)
                <p style="font-size: 12px; color: gray;">現在の画像: {{ $product->img_path }}</p>
            @endif
        </div>
        <br>

        <button type="submit">更新</button>
        <a href="{{ route('product.detail', ['id' => $product->id]) }}">
            <button type="button">戻る</button>
        </a>
    </form>

</body>

</html>