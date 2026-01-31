<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use function Illuminate\Events\queueable;

class AuthController extends Controller
{

    public function signup(Request $request) {
        return view('signup');
    }

    public function register(Request $request) {

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'login' => 'required|string|between:2,100|unique:users',
            'password' => 'required|string|between:8,100',
            'name' => 'required|string|between:2,100',
            'surname' => 'required|string|between:2,100',
            'patronymic' => 'required|string|between:2,100',
            'phone' => 'required|string|between:2,100',
            'email' => 'required|string|email|max:100|unique:users',
        ],
            [
                'login.unique' => 'Этот логин уже есть',
                'login.required' => 'Поле Логин обязательно для заполнения',
                'login.between' => 'Логин должен содержать минимум 6 символов',
                'password.required' => 'Поле Пароль обязательно для заполнения',
                'password.between' => 'Пароль должен содержать минимум 8 символов',
                'name.required' => 'Поле Имя обязательно для заполнения',
                'surname.required' => 'Поле Фамилия обязательно для заполнения',
                'patronymic.required' => 'Поле Отчество обязательно для заполнения',
                'phone.required' => 'Поле Телефон обязательно для заполнения',
                'email.required' => 'Поле Email обязательно для заполнения',
            ]);


       if ($validator->fails()) {
           return redirect('/signup')->withErrors($validator)->withInput();
       }

      $user = User::create([
           'name' => $request['name'],
           'surname' => $request['surname'],
           'patronymic' => $request['patronymic'],
           'phone' => $request['phone'],
           'email' => $request['email'],
           'login' => $request['login'],
           'password' => Hash::make($request['password']),

       ]);

       return redirect('/logins');



    }

        public function logins(Request $request) {
            return view('login');
        }

        public function login(Request $request) {

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'login' => 'required|string|between:2,100',
            'password' => 'required|string|between:8,100',
        ],
        [
          'login.required' => 'Поле обязательно для заполнения',
          'password.required' => 'Поле обязательно для заполнения'
        ]
        );

        if ($validator->fails()) {
            return redirect('/register')->withErrors($validator)->withInput();
        }

        $credentials = $request->only('login', 'password');

        $user = User::where('login', $credentials['login'])->first();

        if(!$user) {
            return redirect()->back()->withErrors(['login' => 'Пользователь с таким логином  не найден'])->withInput($request->only('login', 'password'));
        }

            if (!Hash::check($credentials['password'], $user->password)) {
                return redirect()->back()
                    ->withInput($request->only('login'))
                    ->withErrors([
                        'password' => 'Неверный пароль',
                    ]);
            }

            Auth::login($user);

        return redirect('/');





        }
}
