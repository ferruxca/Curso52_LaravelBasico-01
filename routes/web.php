<?php

use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

Route::view('/', 'home')->name('home');
Route::view('welcome', 'welcome')->name('welcome');

Route::get('about', [AboutController::class, 'index'])->name('about');

Route::get('contact', function () {
    return view('contact');
})->name('contact');

Route::post('send', function (Request $request) {

    $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'tel' => 'nullable|min_digits:10',
        'message' => 'required|string',
    ];

    $messages = [
        'name.required' => 'El campo nombre es obligatorio.',
        'name.string' => 'El campo nombre debe ser una cadena de texto.',
        'name.max' => 'El campo nombre no debe exceder los 255 caracteres.',
        'email.required' => 'El campo correo electrónico es obligatorio.',
        'email.email' => 'El campo correo electrónico debe ser una dirección de correo válida.',
        'email.max' => 'El campo correo electrónico no debe exceder los 255 caracteres.',
        'tel.min_digits' => 'El teléfono debe tener 10 dígitos como mínimo',
        'message.required' => 'El campo mensaje es obligatorio.',
        'message.string' => 'El campo mensaje debe ser una cadena de texto.',
    ];

    // Valida la solicitud
    $validator = Validator::make($request->all(), $rules, $messages);

    // Si la validación falla, redirige hacia atrás con los errores y los datos antiguos
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Si la validación pasa, procesa la solicitud
    $data = $request->all();

    $name = $request->input('name');
    $email = $request->input('email');
    $tel = $request->input('tel');
    $message = $request->input('message');

    return redirect()->back()->with('success', 'Mensaje del usuario ' . $name . ' enviado correctamente');
})->name('enviar');
