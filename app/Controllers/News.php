<?php

namespace App\Controllers;

use App\Models\NewsModel;

class News extends BaseController
{
    public function index()
    {
        $model = new NewsModel();
        $data['news'] = $model->findAll();

        return view('news/index', $data);
    }

    public function create()
    {
        return view('news/create');
    }

    public function save()
    {
        $model = new NewsModel();

        $rules = [
            'title' => 'required|min_length[3]|max_length[128]',
            'slug'  => 'required|alpha_dash',
            'body'  => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return view('news/create', [
                'validation' => $this->validator
            ]);
        }

        $model->save([
            'title' => $this->request->getPost('title'),
            'slug'  => $this->request->getPost('slug'),
            'body'  => $this->request->getPost('body')
        ]);

        return redirect()->to('/news');
    }

    
    public function view($slug)
    {
        $model = new NewsModel();

        $data['news'] = $model->getNews($slug);

        if (!$data['news']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('news/view', $data);
    }
    public function edit($id)
    {
        $model = new NewsModel();

        $data['news'] = $model->find($id);

        if (!$data['news']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('news/edit', $data);
    }

    public function update($id)
    {
        $model = new NewsModel();

        $rules = [
            'title' => 'required|min_length[3]|max_length[128]',
            'slug'  => 'required|alpha_dash',
            'body'  => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            $data['news'] = $model->find($id);
            $data['validation'] = $this->validator;

            return view('news/edit', $data);
        }

        $model->update($id, [
            'title' => $this->request->getPost('title'),
            'slug'  => $this->request->getPost('slug'),
            'body'  => $this->request->getPost('body')
        ]);

        return redirect()->to('/news');
    }

    public function delete($id)
    {
        $model = new NewsModel();
        $model->delete($id);

        return redirect()->to('/news');
    }
}