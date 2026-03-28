{extends "layout.tpl"}

{block name="content"}
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Welcome to Smarty Blog</h1>
        <p class="lead text-muted mb-5">Discover articles across different categories</p>
    </div>
</div>

{foreach $homeData as $section}
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>{$section.category.name}</h2>
        <a href="/category/{$section.category.slug}" class="btn btn-outline-primary btn-sm">All articles</a>
    </div>
    
    {if $section.articles}
        <div class="row">
            {foreach $section.articles as $article}
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        {if $article.image}
                            <img src="{$article.image}" class="card-img-top" alt="{$article.title}">
                        {/if}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="/article/{$article.slug}" class="text-decoration-none">{$article.title}</a>
                            </h5>
                            <p class="card-text text-muted">{$article.description|truncate:100}</p>
                            <div class="mt-auto">
                                <small class="text-muted">{$article.created_at|date_format:"%B %e, %Y"}</small>
                            </div>
                        </div>
                    </div>
                </div>
            {/foreach}
        </div>
    {else}
        <p class="text-muted">No articles in this category yet.</p>
    {/if}
</div>
{/foreach}
{/block}
