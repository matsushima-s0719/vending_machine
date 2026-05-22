<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品情報一覧画面</title>
   <link rel="stylesheet" href="{{ asset('css/vending_machine.css') }}">
</head>

<body>

    <h1>商品情報一覧</h1>

    <a href="{{ route('product.register') }}">
        <button type="button">新規登録</button>
    </a>

    <hr>

    <form action="{{ route('product.index') }}" method="GET">
        <div>
            <label for="searchName">商品名で検索：</label>
            <input type="text" id="searchName" name="search_name" value="{{ request('search_name') }}">
            
            <label for="searchCompany">メーカー名：</label>
            <select id="searchCompany" name="search_company">
                <option value="">メーカーを選択してください</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" {{ request('search_company') == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">検索</button>
        
        </div>
    </form>
    <br>

    <table border="1" class="product_table">
        <thead>
            <tr>
                <th class="product_table-header">ID</th>
                <th class="product_table-header">商品画像</th>
                <th class="product_table-header">商品名</th>
                <th class="product_table-header">価格</th>
                <th class="product_table-header">在庫</th>
                <th class="product_table-header">メーカー名</th>
                <th class="product_table-header">詳細</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td class="product_table-data">{{ $product->id }}</td>
                    <td class="product_table-data">
                        @if ($product->img_path)
                            <img src="{{ asset('storage/' . $product->img_path) }}" alt="商品画像" class="product_table-img">
                        @else
                            <span>なし</span>
                        @endif
                    </td>
                    <td class="product_table-data">{{ $product->product_name }}</td>
                    <td class="product_table-data">{{ $product->price }}円</td>
                    <td class="product_table-data">{{ $product->stock }}個</td>
                    <td class="product_table-data">{{ $product->company_name }}</td>
                    <td class="product_table-data">
                        <a href="{{ route('product.detail', ['id' => $product->id]) }}">
                            <button type="button">詳細</button>
                        </a>
                        <form action="{{ route('product.destroy', ['id' => $product->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>