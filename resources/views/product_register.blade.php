@extends('layouts.app')

@section('content')

    <h1>商品新規登録</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="color: green; font-weight: bold; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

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

@endsection