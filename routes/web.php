<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'api'], function () use ($router) {

    // siswa
    $router->get('siswa/read', 'SiswaController@showAll');
    $router->get('siswa/read/{id}', 'SiswaController@showOne');
    $router->post('siswa/create', 'SiswaController@create');
    $router->put('siswa/update/{id}', 'SiswaController@update');
    $router->delete('siswa/delete/{id}', 'SiswaController@delete');

    // guru
    $router->get('guru/read', 'GuruController@showAll');
    $router->get('guru/read/{id}', 'GuruController@showOne');
    $router->post('guru/create', 'GuruController@create');
    $router->put('guru/update/{id}', 'GuruController@update');
    $router->delete('guru/delete/{id}', 'GuruController@delete');

    // kelas
    $router->get('kelas/read', 'KelasController@showAll');
    $router->get('kelas/read/{id}', 'KelasController@showOne');
    $router->post('kelas/create', 'KelasController@create');
    $router->put('kelas/update/{id}', 'KelasController@update');
    $router->delete('kelas/delete/{id}', 'KelasController@delete');

    // jwt-auth
    $router->post('login', ['uses' => 'AuthController@login']);
    $router->post('logout', ['uses' => 'AuthController@logout']);
    $router->post('refresh', ['uses' => 'AuthController@refresh']);
    $router->post('user-profile', ['uses' => 'AuthController@']);

});
