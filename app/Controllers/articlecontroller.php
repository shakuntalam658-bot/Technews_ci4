<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class ArticleController extends BaseController
{
    public function index()
    {
        $articleModel = new ArticleModel();

        $data['articles'] = $articleModel->findAll();

        return view('articles', $data);
    }
    public function add()
    {
        return view('add_article');
    }

    public function save()
    {
        $articleModel = new \App\Models\ArticleModel();

        $data = [
            'title'    => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'content'  => $this->request->getPost('content'),
            'author'   => $this->request->getPost('author'),
            'date'     => date('Y-m-d H:i:s')
        ];

         $articleModel->insert($data);

        return redirect()->to('/articles');
    }

    public function edit($id)
    {
        $articleModel = new ArticleModel();

        $data['article'] = $articleModel->find($id);

        if (!$data['article']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('edit_article', $data);
    }

    public function update($id)
    {
        $articleModel = new ArticleModel();

        $data = [
            'title'    => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'content'  => $this->request->getPost('content'),
            'author'   => $this->request->getPost('author')
        ];

        $articleModel->update($id, $data);

        return redirect()->to('/articles');
    }
    public function delete($id)
    {
        $articleModel = new ArticleModel();

        $articleModel->delete($id);

        return redirect()->to('/articles');
    }
    public function category($category)
    {
        $articleModel = new ArticleModel();

        $data['articles'] = $articleModel->where('category', $category)->findAll();
        $data['category'] = $category;

        return view('category', $data);
    }



}
