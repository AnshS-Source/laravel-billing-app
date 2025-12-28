<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        return "Invoice list (DB later)";
    }

    public function create()
    {
        return "Create invoice page";
    }

    public function store()
    {
        return "Store invoice (DB later)";
    }
}
