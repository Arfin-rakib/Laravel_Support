<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;

class BlogDetail extends Component
{

    public $blogID = null;
    public function mount($id)
        {
            // Fetch the blog article by its ID
            $this->blogID = $id;
        }
    public function render()
    {
        $article = Article::select('articles.*', 'categories.name as category_name')->leftJoin('categories', 'articles.category_id', 'categories.id')
                    ->FindOrFail($this->blogID);
        return view('livewire.blog-detail', [
            'article' => $article
        ]);
    }
}
