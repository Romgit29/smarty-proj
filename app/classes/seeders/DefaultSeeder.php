<?php

namespace Classes\Seeders;

use Smarty\Smarty;
use Traits\DatabaseConnectionTrait;

class DefaultSeeder extends Smarty
{
    use DatabaseConnectionTrait;

    public function __construct()
    {
        parent::__construct();
        $this->configLoad("app/config/app.conf");
    }

    public function seed()
    {
        $mysqli = $this->getDbConnection();

        $mysqli->begin_transaction();
        try {
            for ($i = 0; $i < 3; $i++) {
                $title = "Title " . $i + 1;
                $description = "Description " . $i + 1;

                $query = $mysqli->prepare("INSERT INTO categories (title, description) VALUES (?, ?)");
                $query->bind_param("ss", $title, $description);

                if ($query->execute()) {
                    $categoryId = $mysqli->insert_id;

                    for ($j = 0; $j < 3; $j++) {
                        $title = "Title " . $j + 1;
                        $description = "Description " . $j + 1;
                        $text = "Text " . $j + 1;
                        $viewsCount = $j + 1;
                        $imageFile = "kitten" . $j + 1 . ".jpg";
                        $createdAt = time();

                        $query = $mysqli->prepare("INSERT INTO articles (title, description, text, view_count, image_url, created_at) VALUES (?, ?, ?, ?, ?, ?)");
                        $query->bind_param("sssisi", $title, $description, $text, $viewsCount, $imageFile, $createdAt);

                        if ($query->execute()) {
                            $articleId = $mysqli->insert_id;

                            $query = $mysqli->prepare("INSERT INTO article_categories (article_id, category_id) VALUES (?, ?)");
                            $query->bind_param("ii", $articleId, $categoryId);

                            if (!$query->execute()) {
                                echo "Ошибка при вставке: " . $query->error;
                            }
                        } else {
                            echo "Ошибка при вставке: " . $query->error;
                        }
                    }
                } else {
                    echo "Ошибка при вставке: " . $query->error;
                }
            }
        } catch (\Exception $e) {
            $mysqli->rollback();
            echo "Ошибка: " . $e->getMessage();
        }

        $mysqli->commit();
        $mysqli->close();
    }
}
