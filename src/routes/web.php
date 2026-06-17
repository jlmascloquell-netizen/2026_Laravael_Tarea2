<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});
Route::get('/employees', function () {
    $employees = Employee::select('id', 'name', 'email', 'department', 'salary')
        ->take(20)
        ->get();

    return view('employees.index', compact('employees'));
});