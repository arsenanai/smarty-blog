{extends "layout.tpl"}

{block name="content"}
<div class="row">
    <div class="col-lg-8">
        <article>
            <header class="mb-4">
                <h1 class="mb-3">{$article.title}</h1>
                <div class="d-flex align-items-center text-muted mb-3">
                    <span class="me-3">{$article.created_at|date_format:"%B %e, %Y"}</span>
                    <span>{$article.views|format_views} views</span>
                </div>
                {if $categories}
                    <div class="mb-3">
                        {foreach $categories as $category}
                            <a href="/category/{$category.slug}" class="badge bg-secondary text-decoration-none me-2">
                                {$category.name}
                            </a>
                        {/foreach}
                    </div>
                {/if}
            </header>

            {if $article.image}
                <div class="mb-4">
                    <img src="{$article.image}" class="img-fluid rounded" alt="{$article.title}">
                </div>
            {/if}

            {if $article.description}
                <div class="lead text-muted mb-4">
                    {$article.description}
                </div>
            {/if}

            <div class="article-body">
                {$article.body|nl2br nofilter}
            </div>
        </article>
    </div>

    <div class="col-lg-4">
        {if $similarArticles}
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Similar Articles</h5>
                </div>
                <div class="card-body">
                    {foreach $similarArticles as $similar}
                        <div class="mb-3 {if !$similar@last}border-bottom pb-3{/if}">
                            <h6 class="mb-2">
                                <a href="/article/{$similar.slug}" class="text-decoration-none">
                                    {$similar.title}
                                </a>
                            </h6>
                            <small class="text-muted">
                                {$similar.created_at|date_format:"%B %e, %Y"} • {$similar.views|format_views} views
                            </small>
                        </div>
                    {/foreach}
                </div>
            </div>
        {/if}
    </div>
</div>
{/block}
