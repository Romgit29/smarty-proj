<?php

namespace Classes\Models;

class Category
{
    public int $id;
    public ?string $url;
    public string $title;
    public array $articles = [];

    public function __construct(object $attributes)
    {
        $this->id = $attributes->id;
        $this->title = $attributes->title;
        if ($attributes->id) {
            $this->url = "http://$_SERVER[HTTP_HOST]/category/{$attributes->id}";
        }
    }
}