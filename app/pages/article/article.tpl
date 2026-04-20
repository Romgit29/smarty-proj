{extends file='../base_template.tpl'}
{block name='title'}Article{/block}
{block name='styles'}
<link rel="stylesheet" href="../pages/article/article.css">{/block}
{block name='content'}
    <div class="article-details-container">
        <h1 class="title">
            {$article->title}
        </h1>
        <div class="description">
            {$article->description}
        </div>
        <div class="article-details-image">
            <img src={$article->image_url} alt="">
        </div>
        <div>
            {$article->text}
        </div>
        <div class="views-counter">
            <svg class="views-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <span class="views-count">{$article->view_count}</span>
        </div>
        <div class='article-details-categories'>
            {foreach from=$article->categories item=category}
                <a href={$category->url}>{$category->title}</a>
            {/foreach}
        </div>
    </div>

    {if !empty($similarArticles)}
        <div class="similar-articles">
            <p>Similar articles</p>
            <div class="article-grid">
                {foreach from=$similarArticles item=article}
                    <article>
                        <div class="article-image">
                            <img src={$article->image_url}>
                        </div>
                        <div class="article-content">
                            <h4>{$article->title}</h4>
                            <p class="article-date">{$article->date}</p>
                            <p class="article-description">{$article->description}</p>
                            <a href={$article->url} class="continue-reading">Continue Reading</a>
                        </div>
                    </article>
                {/foreach}
            </div>
        </div>
    {/if}
{/block}