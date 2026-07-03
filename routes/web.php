<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::event-landing');
Route::livewire('/rsvp', 'pages::event-rsvp');
Route::livewire('/pagamento', 'pages::event-payment');
