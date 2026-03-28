<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smarty Blog</title>
    {if $css_file}
        <link href="/build/{$css_file}" rel="stylesheet">
    {else}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/css/bootstrap.min.css" rel="stylesheet">
    {/if}
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Smarty Blog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    {foreach $categories as $category}
                        <li class="nav-item">
                            <a class="nav-link" href="/category/{$category.slug}">{$category.name}</a>
                        </li>
                    {/foreach}
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        {block name="content"}{/block}
    </div>

    {if $js_file}
        <script src="/build/{$js_file}"></script>
    {else}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/js/bootstrap.bundle.min.js"></script>
    {/if}
</body>
</html>
