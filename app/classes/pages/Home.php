<?php

namespace Classes\Pages;

use Classes\Models\Article;
use Classes\Models\Category;

class Home extends BasePage
{
    private array $categories = [];

    public function setMainQuery(array $params = []): void
    {
        $this->mainQuery = "SELECT categories.* FROM categories";
    }

    public function setFields(array $params = []): void
    {
        $mysqli = $this->getDbConnection();
        $alreadyAddedArticleIds = [];

        if ($result = $mysqli->query($this->mainQuery)) {
            while ($row = $result->fetch_object()) {
                $category = new Category($row);

                $subQuery = "SELECT articles.* FROM articles
                    INNER JOIN article_categories ON article_categories.article_id = articles.id
                    WHERE article_categories.category_id = {$row->id}";
                if (!empty($alreadyAddedArticleIds)) {
                    $subQuery .= " AND articles.id NOT IN (" . implode(',', $alreadyAddedArticleIds) . ")";
                }
                $subQuery .= " ORDER BY created_at DESC LIMIT 3";

                /* 
                    Получение статей
                */
                $subResult = $mysqli->query($subQuery);
                while ($row = $subResult->fetch_object()) {
                    if (!in_array($row->id, $alreadyAddedArticleIds)) {
                        $alreadyAddedArticleIds[] = $row->id;
                    }
                    $category->articles[] = new Article($row);
                }

                if (!empty($category->articles)) {
                    $this->categories[] = $category;
                }
            }

            $this->assign('categories', $this->categories);
        }

        $mysqli->close();
    }
}
