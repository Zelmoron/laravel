<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormController extends Controller
{
    // Отображение формы
    public function show()
    {
        return view('form');
    }

    // Обработка формы
    public function submit(Request $request)
    {
        // Валидация данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ], [
            'name.required' => 'Поле "Имя" обязательно для заполнения',
            'name.max' => 'Поле "Имя" не должно превышать 255 символов',
            'email.required' => 'Поле "Email" обязательно для заполнения',
            'email.email' => 'Введите корректный email адрес',
            'message.required' => 'Поле "Сообщение" обязательно для заполнения',
            'message.max' => 'Поле "Сообщение" не должно превышать 1000 символов',
        ]);

        // Добавление временной метки
        $validated['created_at'] = now()->format('Y-m-d H:i:s');

        // Создание уникального имени файла
        $filename = 'form_' . uniqid() . '.json';

        // Сохранение данных в JSON файл
        Storage::disk('local')->put($filename, json_encode($validated, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        // Редирект с сообщением об успехе
        return redirect()->route('form.show')->with('success', 'Данные успешно сохранены!');
    }

    // Отображение данных
    public function data()
    {
        $files = Storage::disk('local')->files();
        $data = [];

        foreach ($files as $file) {
            // Фильтруем только файлы формы
            if (str_starts_with(basename($file), 'form_') && str_ends_with($file, '.json')) {
                $content = Storage::disk('local')->get($file);
                $decoded = json_decode($content, true);
                if ($decoded) {
                    $decoded['filename'] = basename($file);
                    $data[] = $decoded;
                }
            }
        }

        // Сортировка по дате создания (новые первыми)
        usort($data, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return view('data', ['data' => $data]);
    }
}
