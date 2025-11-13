@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
    <h1 style="font-size: 32px; font-weight: 500; margin-bottom: 16px; color: #1a1a1a;">
        Приложение для работы с формами
    </h1>
    <p style="font-size: 16px; color: #6b7280; margin-bottom: 48px; line-height: 1.6;">
        Простое веб-приложение на Laravel для отправки и просмотра данных
    </p>

    <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 48px;">
        <a href="{{ route('form.show') }}"
           style="display: block; padding: 16px 20px; border: 1px solid #e5e7eb; border-radius: 8px; text-decoration: none; transition: border-color 0.2s;"
           onmouseover="this.style.borderColor='#9ca3af'"
           onmouseout="this.style.borderColor='#e5e7eb'">
            <div style="font-weight: 500; color: #1a1a1a; margin-bottom: 4px;">Заполнить форму</div>
            <div style="font-size: 14px; color: #6b7280;">Отправьте свои данные через форму с валидацией</div>
        </a>

        <a href="{{ route('data.show') }}"
           style="display: block; padding: 16px 20px; border: 1px solid #e5e7eb; border-radius: 8px; text-decoration: none; transition: border-color 0.2s;"
           onmouseover="this.style.borderColor='#9ca3af'"
           onmouseout="this.style.borderColor='#e5e7eb'">
            <div style="font-weight: 500; color: #1a1a1a; margin-bottom: 4px;">Просмотр данных</div>
            <div style="font-size: 14px; color: #6b7280;">Посмотрите все отправленные данные в таблице</div>
        </a>
    </div>

    <div style="padding: 20px; background: #f9fafb; border-radius: 8px; border: 1px solid #e5e7eb;">
        <h2 style="font-size: 16px; font-weight: 500; margin-bottom: 12px; color: #1a1a1a;">Возможности</h2>
        <ul style="list-style: none; font-size: 14px; color: #6b7280; line-height: 1.8;">
            <li>• Валидация форм на стороне сервера</li>
            <li>• Сохранение данных в JSON формате</li>
            <li>• Отображение данных в таблице</li>
        </ul>
    </div>
</div>
@endsection
