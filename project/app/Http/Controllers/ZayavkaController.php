<?php

namespace App\Http\Controllers;

use App\Models\Zayavka;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ZayavkaController extends Controller
{
    public function index()
    {
        $courses = [
            'Основы алгоритмизации и программирования',
            'Основы веб-дизайна',
            'Основы проектирования баз данных'
        ];

        return view('zayavka', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'date' => 'required|',
            'payment_method' => 'required|in:cash,transfer',
        ],
            [
                'name.required' => 'Необходимо выбрать курс',
                'date.required' => 'Дата начала обучения должна быть указана',
                'date.date_format' => 'Дата должна быть в формате ДД.ММ.ГГГГ',
                'payment_method.required' => 'Необходимо выбрать способ оплаты',
                'payment_method.in' => 'Выбран некорректный способ оплаты',
            ]);

        $validated['user_id'] = Auth::id();


        Zayavka::create($validated);

    }

}
