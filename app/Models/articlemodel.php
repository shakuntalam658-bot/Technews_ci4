<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'technews';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'category',
        'content',
        'author',
        'date'
    ];
}
