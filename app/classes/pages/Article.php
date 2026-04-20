<?php

namespace Classes\Pages;

use Classes\Models\Article as ArticleModel;

class Article extends BasePage
{
    private ?string $similarArticlesQuery;

    public function setMainQuery(array $params = []): void
    {
        $categoriesSub = "SELECT 
                article_categories.article_id, 
                JSON_ARRAYAGG(
                    JSON_OBJECT(
                        'id', article_categories.category_id,
                        'title', categories.title
                    )
                ) as categories
            FROM article_categories
            INNER JOIN categories ON article_categories.category_id = categories.id
            WHERE article_categories.article_id = {$params["id"]}
            GROUP BY article_categories.article_id
            ";

        $this->mainQuery = "SELECT articles.*, sub.categories FROM articles
            INNER JOIN ($categoriesSub) as sub ON sub.article_id = articles.id
            WHERE articles.id = {$params["id"]}
            LIMIT 1";
    }

    public function setSimilarArticlesQuery(int $id, array $categories): void
    {
        $ids = implode(',', array_column($categories, 'id'));
        $categoriesSub = "SELECT articles.id, COUNT(articles.id) as count
            FROM articles
            INNER JOIN article_categories ON article_categories.article_id = articles.id
            WHERE article_categories.category_id IN ($ids)
            AND articles.id <> $id
            GROUP BY articles.id";

        $this->similarArticlesQuery = "SELECT articles.* FROM ($categoriesSub) AS sub
            INNER JOIN articles ON articles.id = sub.id
            ORDER BY sub.count DESC, articles.id DESC
            LIMIT 3
            ";
    }

    public function setFields(array $params = []): void
    {
        $mysqli = $this->getDbConnection();
        
        $article = $mysqli->query($this->mainQuery)
            ->fetch_object();
        $articleModel = new ArticleModel($article);

        $this->setSimilarArticlesQuery($params['id'], $articleModel->categories);
        $similarArticles = [];
        if ($result = $mysqli->query($this->similarArticlesQuery)) {
            while ($row = $result->fetch_object()) {
                $similarArticles[] = new ArticleModel($row);
            }
        }

        $this->assign('article', $articleModel);
        $this->assign('similarArticles', $similarArticles);

        $mysqli->close();
    }
}
