@extends('layouts.app')

@section('title', 'Просмотр данных')

@push('styles')
<style>
    .data-container {
        max-width: 900px;
        margin: 0 auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }
    thead {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    th {
        padding: 12px 16px;
        text-align: left;
        font-weight: 500;
        font-size: 13px;
        color: #6b7280;
    }
    td {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        color: #1a1a1a;
    }
    tbody tr:hover {
        background-color: #f9fafb;
    }
    tbody tr:last-child td {
        border-bottom: none;
    }
    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }
    .empty-state-text {
        font-size: 15px;
        color: #6b7280;
        margin-bottom: 24px;
    }
</style>
@endpush

@section('content')
<div class="data-container">
    <h1 style="margin-bottom: 8px; color: #1a1a1a; font-size: 28px; font-weight: 500;">
        Отправленные данные
    </h1>
    <p style="margin-bottom: 32px; color: #6b7280; font-size: 15px;">
        @if(count($data) > 0)
            Всего записей: {{ count($data) }}
        @else
            Список пустой
        @endif
    </p>

    @if(count($data) > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 25%;">Имя</th>
                    <th style="width: 30%;">Email</th>
                    <th style="width: 30%;">Сообщение</th>
                    <th style="width: 15%;">Дата</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['email'] }}</td>
                        <td>{{ Str::limit($item['message'], 80) }}</td>
                        <td style="font-size: 13px; color: #6b7280;">
                            {{ \Carbon\Carbon::parse($item['created_at'])->format('d.m.Y') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <div class="empty-state-text">
                Данные пока не отправлены
            </div>
            <a href="{{ route('form.show') }}" style="display: inline-block; background: #1a1a1a; color: white; padding: 10px 16px; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 500; transition: background-color 0.2s;"
               onmouseover="this.style.backgroundColor='#404040'"
               onmouseout="this.style.backgroundColor='#1a1a1a'">
                Заполнить форму
            </a>
        </div>
    @endif
</div>
@endsection