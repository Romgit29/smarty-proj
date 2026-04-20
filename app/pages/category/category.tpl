{extends file='../base_template.tpl'}
{block name='title'}Category{/block}
{block name='styles'}
<link rel="stylesheet" href="../pages/category/category.css">{/block}
{block name='scripts'}<script defer src="../pages/category/category.js"></script>{/block}
{block name='content'}
<div class="category-header">
    <h2>{$title|upper}</h2>
</div>

<div class="category-description">
    <p>{$description}</p>
</div>

<button class="sort-button" id="sort-button">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sort-down"
        viewBox="0 0 16 16">
        <path
            d="M3.5 2.5a.5.5 0 0 0-1 0v8.793l-1.146-1.147a.5.5 0 0 0-.708.708l2 1.999.007.007a.497.497 0 0 0 .7-.006l2-2a.5.5 0 0 0-.707-.708L3.5 11.293V2.5zm3.5 1a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zM7.5 6a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zm0 3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3zm0 3a.5.5 0 0 0 0 1h1a.5.5 0 0 0 0-1h-1z" />
    </svg>
    Sort
</button>

<div class="dropdown-content" id="sort-button-dropdown">
    <div class="sort-type">
        <div class="sort-type-radio-wrap">
            <input type="radio" id="sort_asc" name="sort" value=1>
            <label> ascending</label>
        </div>
        <div class="sort-type-radio-wrap">
            <input type="radio" id="sort_desc" name="sort" value=2 checked=true>
            <label> descending</label>
        </div>
    </div>
    <button class="dropdown-sort-button" id="sort-by-views">Views</button>
    <button class="dropdown-sort-button" id="sort-by-date">Publication date</button>
</div>

<div class="article-list-container">
    <div class="article-list">
        {foreach from=$articles item=article}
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

<nav class="pagination-container">
    <ul class="pagination">
        {if $paginatorData->has_more_pages_left}
            <li class="page-item"><button value={$paginatorData->active_page - 1} class="page-link prev">←</button></li>
        {/if}
        {foreach from=$paginatorData->pages item=page}
            <li class="page-item"><button value={$page} class="page-link {if $page === $paginatorData->active_page}active{/if}">{$page}</button></li>    
        {/foreach}
        {if $paginatorData->show_dots}
            <li class="page-item"><span class="page-link dots">...</span></li>
            <li class="page-item"><button value={$paginatorData->total_pages} class="page-link">{$paginatorData->total_pages}</button></li>
        {/if}
        {if $paginatorData->has_more_pages_right}
            <li class="page-item"><button value={$paginatorData->active_page + 1} class="page-link next">→</button></li>
        {/if}
    </ul>
</nav>
{/block}