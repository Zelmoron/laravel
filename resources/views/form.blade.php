@extends('layouts.app')

@section('title', 'Форма обратной связи')

@push('styles')
<style>
    .form-container {
        max-width: 580px;
        margin: 0 auto;
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #1a1a1a;
        font-size: 14px;
    }
    input[type="text"],
    input[type="email"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 15px;
        transition: border-color 0.2s;
        font-family: inherit;
        color: #1a1a1a;
    }
    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus {
        outline: none;
        border-color: #9ca3af;
    }
    textarea {
        resize: vertical;
        min-height: 100px;
    }
    .error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 4px;
    }
    .has-error input,
    .has-error textarea {
        border-color: #dc2626;
    }
    button[type="submit"] {
        background: #1a1a1a;
        color: white;
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    button[type="submit"]:hover {
        background: #404040;
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <h1 style="margin-bottom: 8px; color: #1a1a1a; font-size: 28px; font-weight: 500;">
        Форма обратной связи
    </h1>
    <p style="margin-bottom: 32px; color: #6b7280; font-size: 15px;">
        Заполните все поля формы
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('form.submit') }}" method="POST">
        @csrf

        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
            <label for="name">Имя</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Введите ваше имя">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="example@mail.com">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group {{ $errors->has('message') ? 'has-error' : '' }}">
            <label for="message">Сообщение</label>
            <textarea id="message" name="message" placeholder="Введите ваше сообщение">{{ old('message') }}</textarea>
            @error('message')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Отправить</button>
    </form>
</div>
@endsection