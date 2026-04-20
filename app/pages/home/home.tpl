{extends file='../base_template.tpl'}
{block name='title'}Home{/block}
{block name='styles'}
<link rel="stylesheet" href="pages/home/home.css">{/block}
{block name='content'}
    <section class="category">
        {foreach from=$categories item=category}
            <div class="category-header">
                <h2>{$category->title|upper}</h2>
                <a href={$category->url} class="view-all">View all</a>
            </div>

            <div class="article-grid">
                {foreach from=$category->articles item=article}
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
        {/foreach}
    </section>
{/block}