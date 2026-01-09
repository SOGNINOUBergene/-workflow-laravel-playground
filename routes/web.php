<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
        $name = 'SmartBiblio';
 return view('test', compact('name'));  
 
 }) ->name('accueil')  ;  

 Route::get('/apropos', function(){ 
    $text = 'La plateforme SmartBiblio permet aux usagers de rechercher facilement des livres disponibles,
     de consulter leurs informations détaillées et de soumettre des demandes d’emprunt en ligne,
      sans avoir à se déplacer. Elle offre ainsi une expérience simple, rapide et accessible à tout
       moment.';
    return view ('apropos', compact ('text'));
 }) ->name('about')  ;

 Route::get('/contact', function () {
        $email = 'sogninoudimitrie@gmail.com';
        $tel = 62579971;
 return view('contact', compact('tel','email'));  
 
 })  ->name('contact') ;  


