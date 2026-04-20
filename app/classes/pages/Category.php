<?php

namespace Classes\Pages;

use Classes\Enums\Category\SortField;
use Classes\Enums\SortDirection;
use Classes\Models\Article;

class Category extends BasePage
{
    private ?string $articlesQuery;

    public function setMainQuery(array $params = []): void
    {
        $this->mainQuery = "SELECT categories.* FROM categories
            WHERE categories.id = {$params["id"]}
            LIMIT 1";
    }

    public function setArticlesQuery(array $params = []): void
    {
        $articlesQuery = "SELECT articles.* FROM articles
            INNER JOIN article_categories ON article_categories.article_id = articles.id
            WHERE article_categories.category_id = $params[id]";

        if ($params['sortType'] && $params['sortDirection']) {
            $sortField = SortField::from($params['sortType'])->label();
            $sortDirection = SortDirection::from($params['sortDirection'])->label();
            $articlesQuery .= " ORDER BY articles.$sortField $sortDirection";
        } else {
            $articlesQuery .= " ORDER BY articles.id DESC";
        }
        
        $articlesQuery .= " LIMIT 10 OFFSET " . ($params['page'] - 1) * 10;

        $this->articlesQuery = $articlesQuery;
    }

    public function setFields(array $params = []): void
    {
        $mysqli = $this->getDbConnection();

        if ($result = $mysqli->query($this->mainQuery)) {
            while ($row = $result->fetch_object()) {
                $this->assign('title', $row->title);
                $this->assign('description', $row->description);
            }
        }

        $articles = [];
        if ($result = $mysqli->query($this->articlesQuery)) {
            while ($row = $result->fetch_object()) {
                $articles[] = new Article($row);
            }
        }

        $this->setPaginatorData($params['id'], $params['page'] ?? 1);

        $this->assign('articles', $articles);

        $mysqli->close();
    }

    private function setPaginatorData(int $categoryId, int $page): void
    {
        $hasMorePagesLeft = false;
        $hasMorePagesLeftPage = null;
        $hasMorePagesRight = false;
        $hasMorePagesRightPage = null;
        $totalPages = 1;
        $showDots = false;

        $mysqli = $this->getDbConnection();
        $count = (int) $mysqli->query("SELECT COUNT(articles.id) FROM articles 
            INNER JOIN article_categories ON article_categories.article_id = articles.id
            WHERE article_categories.category_id = $categoryId")
            ->fetch_column();
        $mysqli->close();

        $pages = $count === 0 ? [1] : range(1, ceil($count / 10));
        $pages = array_map('intval', $pages);
        $key = array_search($page, $pages); 
        $totalPages = end($pages);
        $firstPage = $pages[0];

        if ($page === $firstPage) {
            $paginatorPages = [
                $page,
                $pages[$key + 1] ?? null,
                $pages[$key + 2] ?? null
            ];
        } else if ($page === $totalPages) {
            $paginatorPages = [
                $pages[$key - 2] ?? null,
                $pages[$key - 1] ?? null,
                $page
            ];
        } else {
            $paginatorPages = [
                $pages[$key - 1],
                $page,
                $pages[$key + 1]
            ];
        }

        $paginatorPages = array_values(array_filter($paginatorPages));

        if (isset($paginatorPages[0])) {
            $key = array_search($paginatorPages[0], $pages); 
            if (array_key_exists($key - 1, $pages)) {
                $hasMorePagesLeft = true;
                $hasMorePagesLeftPage = $pages[$key - 1];
            }
        }

        if (isset($paginatorPages[2])) {
            $key = array_search($paginatorPages[2], $pages); 
            if (array_key_exists($key + 1, $pages)) {
                $hasMorePagesRight = true;
                $hasMorePagesRightPage = $pages[$key + 1];
            }
        }

        if (count($paginatorPages) === 3 && $paginatorPages[2] < $totalPages) {
            $showDots = true;
        }

        $this->assign('paginatorData', (object) [
            'pages' => $paginatorPages,
            'has_more_pages_left' => $hasMorePagesLeft,
            'has_more_pages_left_page' => $hasMorePagesLeftPage,
            'has_more_pages_right' => $hasMorePagesRight,
            'has_more_pages_right_page' => $hasMorePagesRightPage,
            'active_page' => $page,
            'total_pages' => $totalPages,
            'show_dots' => $showDots,
        ]);
    }
}
