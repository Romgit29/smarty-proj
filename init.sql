CREATE TABLE IF NOT EXISTS categories (
	id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, 
	title VARCHAR(255), 
	description VARCHAR(1000), 
	PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS articles (
	id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, 
	title VARCHAR(255),
	image_url VARCHAR(255),
	description VARCHAR(1000), 
	text TEXT,
	view_count INT UNSIGNED,
	created_at BIGINT UNSIGNED,
	PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS article_categories (
	id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, 
	category_id BIGINT UNSIGNED NOT NULL,
	article_id BIGINT UNSIGNED NOT NULL,
	CONSTRAINT article_categories_article 
	    FOREIGN KEY (article_id) REFERENCES articles(id) 
	    ON DELETE CASCADE,
	CONSTRAINT article_categories_category 
	    FOREIGN KEY (category_id) REFERENCES categories(id) 
	    ON DELETE CASCADE,
	PRIMARY KEY (id)
);
