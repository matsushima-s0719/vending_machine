<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品情報詳細画面</title>
    <link rel="stylesheet" href="{{ asset('css/vending_machine.css') }}">
</head>

<body>

    <h1>商品情報詳細</h1>

    <table border="1" class="detail_table">
        <tr>
            <th class="detail_table-header">商品情報ID</th>
            <td class="detail_table-data">{{ $product->id }}</td>
        </tr>
        <tr>
            <th class="detail_table-header">商品画像</th>
            <td class="detail_table-data">
                @if ($product->img_path)
                    <img src="{{ asset('storage/' . $product->img_path) }}" alt="商品画像" class="detail_table-img">
                @else
                    <span>なし</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="detail_table-header">商品名</th>
            <td class="detail_table-data">{{ $product->product_name }}</td>
        </tr>
        <tr>
            <th class="detail_table-header">メーカー</th>
            <td class="detail_table-data">{{ $product->company_name }}</td>
        </tr>
        <tr>
            <th class="detail_table-header">価格</th>
            <td class="detail_table-data">{{ $product->price }}円</td>
        </tr>
        <tr>
            <th class="detail_table-header">在庫数</th>
            <td class="detail_table-data">{{ $product->stock }}個</td>
        </tr>
        <tr>
            <th class="detail_table-header">コメント</th>
            <td class="detail_table-data">{{ $product->comment }}</td>
        </tr>
    </table>

    <br>
    <a href="{{ route('product.edit', ['id' => $product->id]) }}">
        <button type="button">編集</button>
    </a>
    <a href="{{ route('product.index') }}">
        <button type="button">戻る</button>
    </a>

</body>

</html>