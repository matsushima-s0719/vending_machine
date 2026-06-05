@extends('layouts.app')

@section('content')
<div class="container"> <h1>商品情報一覧</h1>

    <a href="{{ route('product.register') }}">
        <button type="button">新規登録</button>
    </a>

    <hr>

    <form action="{{ route('product.index') }}" method="GET" id="searchForm">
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

            <br><br>
            <label for="minPrice">価格：</label>
            <input type="number" id="minPrice" name="min_price" placeholder="下限" value="{{ request('min_price') }}"> 円 〜
            <input type="number" id="maxPrice" name="max_price" placeholder="上限" value="{{ request('max_price') }}"> 円

            &nbsp;&nbsp;&nbsp;&nbsp;

            <label for="minStock">在庫数：</label>
            <input type="number" id="minStock" name="min_stock" placeholder="下限" value="{{ request('min_stock') }}"> 個 〜
            <input type="number" id="maxStock" name="max_stock" placeholder="上限" value="{{ request('max_stock') }}"> 個

            <button type="submit" id="searchBtn">検索</button>
        </div>
    </form>
    <br>

    <table class="table table-bordered table-hover product_table" style="width: 100%; background-color: white;">
        <thead>
            <tr>
                <th class="product_table-header" style="cursor: pointer; text-decoration: underline;">ID</th>
                <th class="product_table-header">商品画像</th>
                <th class="product_table-header" style="cursor: pointer; text-decoration: underline;">商品名</th>
                <th class="product_table-header" style="cursor: pointer; text-decoration: underline;">価格</th>
                <th class="product_table-header" style="cursor: pointer; text-decoration: underline;">在庫</th>
                <th class="product_table-header" style="cursor: pointer; text-decoration: underline;">メーカー名</th>
                <th class="product_table-header">詳細</th>
            </tr>
        </thead>
        <tbody id="productTableBody">
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        @if($product->img_path)
                            <img src="{{ asset('storage/' . $product->img_path) }}" alt="商品画像" width="50">
                        @else
                            なし
                        @endif
                    </td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->price }}円</td>
                    <td>{{ $product->stock }}個</td>
                    <td>{{ $product->company_name }}</td>
                    <td>
                        <a href="{{ route('product.detail', ['id' => $product->id]) }}">詳細</a>
                        <form action="{{ route('product.destroy', ['id' => $product->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn" data-id="{{ $product->id }}">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

<script>
$(document).ready(function() {
    
    // ① 自作ソート機能
    $('.product_table th').on('click', function() {
        let index = $(this).index();
        if (index === 1 || index === 6) return;

        let tbody = $('#productTableBody');
        let rows = tbody.find('tr').toArray();
        
        let isAsc = $(this).data('asc') === undefined ? true : $(this).data('asc');
        $(this).data('asc', !isAsc);

        rows.sort(function(a, b) {
            let valA = $(a).children('td').eq(index).text().replace(/[円個]/g, '').trim();
            let valB = $(b).children('td').eq(index).text().replace(/[円個]/g, '').trim();
            
            if ($.isNumeric(valA) && $.isNumeric(valB)) {
                return isAsc ? valA - valB : valB - valA;
            }
            return isAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
        });

        $.each(rows, function(index, row) {
            tbody.append(row);
        });
    });

    // ② 検索フォームの非同期処理（Ajax）
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('product.index') }}",
            type: "GET",
            data: formData,
            dataType: "html",
            success: function(response) {
                let newTableBody = $(response).find('#productTableBody').html();
                $('#productTableBody').html(newTableBody);
            },
            error: function() {
                alert('検索処理に失敗しました。');
            }
        });
    });

    // ③ 削除ボタンの非同期処理
    $(document).on('submit', '.product_table form', function(e) {
        e.preventDefault(); 

        if (!confirm('本当にこの商品を削除しますか？')) {
            return false;
        }

        let $form = $(this);
        let $tr = $form.closest('tr'); 

        $.ajax({
            url: $form.attr('action'), 
            type: 'POST',              
            data: $form.serialize(),   
            success: function(response) {
                if (response.success) {
                    $tr.fadeOut(500, function() {
                        $(this).remove(); 
                    });
                } else {
                    alert('通信は成功しましたが、削除フラグが立ちませんでした。');
                }
            },
            error: function(xhr, status, error) {
                alert('【センサー作動！】削除に失敗しました。\n■エラー番号（ステータス）: ' + xhr.status + '\n■エラー内容: ' + error);
            }
        });
    });

});
</script>
@endsection