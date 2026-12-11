<?php

namespace App\Controllers;

use App\Models\PostModel;

class News extends BaseController
{
    public function index()
    {
        $postModel = new PostModel();

        $data['posts'] = $postModel->orderBy('id', 'DESC')->findAll();

        return view('news', $data);
    }
}