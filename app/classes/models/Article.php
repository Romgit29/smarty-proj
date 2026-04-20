<?php

namespace Classes\Models;

class Article
{
    public string $url;
    public string $title;
    public string $description;
    public string $text;
    public string $image_url;
    public string $date;
    public ?array $categories;
    public int $view_count;

    public function __construct(object $attributes)
    {
        $categories = $attributes->categories ?? [];
        if (is_string($categories)) {
            $categories = json_decode($categories);
        }

        $this->url = "http://$_SERVER[HTTP_HOST]/article/{$attributes->id}";
        $this->title = $attributes->title;
        $this->text = $attributes->text;
        $this->description = $attributes->description;
        $this->image_url = "http://$_SERVER[HTTP_HOST]/img/{$attributes->image_url}";
        $this->date = date('F d, Y', $attributes->created_at);
        $this->view_count = $attributes->view_count;
        $this->categories = array_map(function($row) {
            return new Category($row);
        }, $categories);
    }
}