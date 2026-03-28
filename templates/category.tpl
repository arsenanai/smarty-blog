{extends "layout.tpl"}

{block name="content"}
<div class="row">
    <div class="col-12">
        <h1 class="mb-3">{$category.name}</h1>
        {if $category.description}
            <p class="lead text-muted mb-4">{$category.description}</p>
        {/if}
        
        <div class="sort-links mb-4">
            <span class="me-3">Sort by:</span>
            <a href="?sort=date" class="me-3 {if $sort == 'date'}active fw-bold{/if}">Date</a>
            <a href="?sort=views" class="{if $sort == 'views'}active fw-bold{/if}">Views</a>
        </div>
    </div>
</div>

{if $articles}
    <div class="row">
        {foreach $articles as $article}
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    {if $article.image}
                        <img src="{$article.image}" class="card-img-top" alt="{$article.title}">
                    {/if}
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="/article/{$article.slug}" class="text-decoration-none">{$article.title}</a>
                        </h5>
                        <p class="card-text text-muted">{$article.description|truncate:120}</p>
                        <div class="mt-auto">
                            <small class="text-muted">
                                {$article.created_at|date_format:"%B %e, %Y"} • {$article.views|format_views} views
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        {/foreach}
    </div>
    
    {if $totalPages > 1}
        <nav aria-label="Category pagination" class="mt-4">
            <ul class="pagination pagination-sm justify-content-center">
                {if $page > 1}
                    <li class="page-item"><a class="page-link" href="?sort={$sort}&page=1">First</a></li>
                    <li class="page-item"><a class="page-link" href="?sort={$sort}&page={$page-1}">Prev</a></li>
                {/if}
                
                {if $startPage > 1}<li class="page-item disabled"><span class="page-link">...</span></li>{/if}
                
                {for $i=$startPage to $endPage}
                    <li class="page-item {if $i == $page}active{/if}">
                        <a class="page-link {if $i == $page}text-white{/if}" href="?sort={$sort}&page={$i}">{$i}</a>
                    </li>
                {/for}
                
                {if $endPage < $totalPages}<li class="page-item disabled"><span class="page-link">...</span></li>{/if}
                
                {if $page < $totalPages}
                    <li class="page-item"><a class="page-link" href="?sort={$sort}&page={$page+1}">Next</a></li>
                    <li class="page-item"><a class="page-link" href="?sort={$sort}&page={$totalPages}">Last</a></li>
                {/if}
            </ul>
        </nav>
    {/if}
{else}
    <div class="row">
        <div class="col-12">
            <p class="text-muted">No articles found in this category.</p>
        </div>
    </div>
{/if}
{/block}
