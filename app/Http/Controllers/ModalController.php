<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ModalController extends Controller
{
    public function index() {
        return Inertia::render('modal/Main', []);
    }

    public function show($id) {
        return Inertia::modal('modal/Modal', [
            'id' => $id,
        ])->baseRoute('modal');
    }
}
