<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index() {
        return "All Photos";
    }

    public function create() {
        return "Create Photo Form";
    }

    public function store() {
        return "Photo Saved";
    }

    public function show($id) {
        return "Showing Photo " . $id;
    }

    public function edit($id) {
        return "Edit Photo " . $id;
    }

    public function update($id) {
        return "Photo Updated " . $id;
    }

    public function destroy($id) {
        return "Photo Deleted " . $id;
    }
   }
