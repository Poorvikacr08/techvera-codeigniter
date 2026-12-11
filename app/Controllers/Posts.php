<?php

namespace App\Controllers;

use App\Models\PostModel;

class Posts extends BaseController
{
    public function index()
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        $postModel = new PostModel();

        $data['posts'] = $postModel->orderBy('id', 'DESC')->findAll();

        return view('posts', $data);
    }

    public function add()
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        return view('add_post');
    }

    public function save()
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        $postModel = new PostModel();

        $postModel->insert([
            'title' => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'content' => $this->request->getPost('content'),
        ]);

        return redirect()->to(site_url('posts'));
    }

    public function edit($id)
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        $postModel = new PostModel();

        $data['post'] = $postModel->find($id);

        if (! $data['post']) {
            return redirect()->to(site_url('posts'));
        }

        return view('edit_post', $data);
    }

    public function update($id)
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        $postModel = new PostModel();

        $postModel->update($id, [
            'title' => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'content' => $this->request->getPost('content'),
        ]);

        return redirect()->to(site_url('posts'));
    }

    public function delete($id)
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        $postModel = new PostModel();

        $data['post'] = $postModel->find($id);

        if (! $data['post']) {
            return redirect()->to(site_url('posts'));
        }

        return view('delete_post', $data);
    }

    public function remove($id)
    {
        if (! session()->get('username')) {
            return redirect()->to(site_url('login'));
        }

        $postModel = new PostModel();

        $postModel->delete($id);

        return redirect()->to(site_url('posts'));
    }
}