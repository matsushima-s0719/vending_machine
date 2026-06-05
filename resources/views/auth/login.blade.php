@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="margin-top: 50px; background-color: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e3e6f0;">
                
                <h1 style="text-align: center; margin-bottom: 30px; font-weight: bold; color: #4e73df;">ログイン</h1>

                @if ($errors->any())
                    <div style="color: red; margin-bottom: 20px; background-color: #fff3f3; padding: 15px; border-radius: 4px; border: 1px solid #fecaca;">
                        <ul style="list-style: none; padding-left: 0; margin-bottom: 0;">
                            @foreach ($errors->all() as $error)
                                <li>⚠️ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 20px;">
                        <label for="email" style="font-weight: bold; display: block; margin-bottom: 8px; color: #4e73df;">メールアドレス：</label>
                        <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #d1d3e2; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    
                    <div style="margin-bottom: 25px;">
                        <label for="password" style="font-weight: bold; display: block; margin-bottom: 8px; color: #4e73df;">パスワード：</label>
                        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #d1d3e2; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    
                    <button type="submit" style="width: 100%; padding: 12px; font-weight: bold; background-color: #4e73df; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">ログイン</button>
                </form>

                <hr style="margin: 30px 0; border: 0; border-top: 1px solid #e3e6f0;">
                
                <div style="text-align: center;">
                    <p style="margin-bottom: 15px; color: #858796; font-size: 14px;">初めてご利用の方はこちら</p>
                    <a href="{{ route('register') }}" style="display: inline-block; padding: 10px 25px; background-color: #858796; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 14px;">新規登録画面へ</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection