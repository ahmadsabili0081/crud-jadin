<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(){
        $data = [
            'title' => "Produk | PT. JADIN PRATAMA"
        ];
        return view('produk.index', $data);
    }

    public function serialnumber(){
         $data = [
            'title' => "Serial Number | PT. JADIN PRATAMA"
        ];
        return view('serialnumber.index', $data);
    }

    public function joborder(){
        $data = [
            'title' => "Job Order | PT. JADIN PRATAMA"
        ];
        return view('joborder.index', $data);
    }

    public function vendor(){
        $data = [
            'title' => "Job Vendor | PT. JADIN PRATAMA"
        ];
        return view('vendorjob.index', $data);
    }
}
