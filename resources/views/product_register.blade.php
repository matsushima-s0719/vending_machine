<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品新規登録画面</title>
    <link rel="stylesheet" href="{{ asset('css/vending_machine.css') }}">
</head>

<body>

    <h1>商品新規登録</h1>

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="productName">商品名<span class="required_mark">＊</span>：</label>
            <input type="text" id="productName" name="name" required>
        </div>
        <br>

        <div>
            <label for="productCompany">メーカー<span class="required_mark">＊</span>：</label>
            <select id="productCompany" name="company_id" required>
                <option value="">メーカーを選択してください</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="productPrice">価格<span class="required_mark">＊</span>：</label>
            <input type="number" id="productPrice" name="price" required> 円
        </div>
        <br>

        <div>
            <label for="productStock">在庫数<span class="required_mark">＊</span>：</label>
            <input type="number" id="productStock" name="stock" required> 個
        </div>
        <br>

        <div>
            <label for="productComment">コメント：</label><br>
            <textarea id="productComment" name="comment" rows="4" cols="40" placeholder="商品のコメントを入力してください"></textarea>
        </div>
        <br>

        <div>
            <label for="productImage">商品画像：</label>
            <input type="file" id="productImage" name="image" accept="image/*">
        </div>
        <br>

        <button type="submit">登録</button>
        <a href="{{ route('product.index') }}">
            <button type="button">戻る</button>
        </a>
    </form>

</body>

</html>