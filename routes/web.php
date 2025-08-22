<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
Route::get(
    '/',
    function () {
        return Inertia::render(
            'Dashboard/Index',
            [
                'title' => 'ABC不動産株式会社 - トップページ',
            ]
        );
    }
)->name( 'homepage' );

Route::get(
    '/about',
    function () {
        return Inertia::render(
            'About',
            [
                'title' => '会社概要 - ABC不動産株式会社',
            ]
        );
    }
)->name( 'about' );

Route::post(
    '/contact',
    function () {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string',
            'message' => 'required|string|max:1000',
        ], [
            'name.required' => 'お名前は必須です。',
            'name.string' => 'お名前は文字列で入力してください。',
            'name.max' => 'お名前は255文字以内で入力してください。',
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => '有効なメールアドレスを入力してください。',
            'email.max' => 'メールアドレスは255文字以内で入力してください。',
            'phone.string' => '電話番号は文字列で入力してください。',
            'phone.max' => '電話番号は20文字以内で入力してください。',
            'subject.string' => 'お問い合わせ種別は文字列で選択してください。',
            'message.required' => 'お問い合わせ内容は必須です。',
            'message.string' => 'お問い合わせ内容は文字列で入力してください。',
            'message.max' => 'お問い合わせ内容は1000文字以内で入力してください。',
        ]);

        // ここで実際のメール送信処理などを行います
        // 今回はデモなので成功レスポンスのみ返します
        
        return back()->with('success', 'お問い合わせを受け付けました。');
    }
)->name( 'contact' );