{if $kbarticle.voted}
    {include file="$template/includes/alert.tpl" type="success alert-bordered-left" msg="{lang key="knowledgebaseArticleRatingThanks"}" textcenter=true}
{/if}

<div class="card">
    <div class="card-body">
        <h1>
            {$kbarticle.title}
            <a href="#" class="btn btn-default btn-sm float-right" onclick="window.print();return false">
                <i class="fas fa-print"></i>
                {lang key='print'}
            </a>
        </h1>

        <ul class="list-inline">
            {if $kbarticle.tags}
                <li class="list-inline-item pr-3">
                    <span class="badge badge-pill badge-info">
                        <i class="fas fa-code mr-1"></i>
                        {$kbarticle.tags}
                    </span>
                </li>
            {/if}
            <li class="list-inline-item text-sm pr-3 text-muted"><i class="fas fa-thumbs-up mr-2"></i>{$kbarticle.useful}</li>
            {if $articlePosition && $articlePosition.total > 1}
                <li class="list-inline-item text-sm pr-3 text-primary font-weight-bold">
                    <i class="fas fa-book-open mr-1"></i> Article {$articlePosition.current} of {$articlePosition.total}
                    {if $kbCategory.name} in {$kbCategory.name}{/if}
                </li>
            {/if}
        </ul>

        <hr>

        <style>
        /* Knowledgebase Article Hero Banner & Clean Typography */
        .kb-article-body,
        .kb-bilingual-article {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1e293b;
            font-size: 15px;
            line-height: 1.75;
        }
        .kb-bilingual-article > div:first-child,
        .kb-article-body .kb-bilingual-article > div:first-child,
        .kb-article-hero {
            background-color: #0284c7 !important;
            background: linear-gradient(135deg, #1e3a8a 0%, #0284c7 100%) !important;
            color: #ffffff !important;
            padding: 26px 30px !important;
            border-radius: 14px !important;
            margin-bottom: 28px !important;
            box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.25) !important;
            display: block !important;
        }
        .kb-bilingual-article > div:first-child h2,
        .kb-article-body .kb-bilingual-article > div:first-child h2,
        .kb-article-hero h2 {
            color: #ffffff !important;
            margin: 0 0 10px !important;
            font-size: 22px !important;
            font-weight: 800 !important;
            line-height: 1.3 !important;
        }
        .kb-bilingual-article > div:first-child p,
        .kb-article-body .kb-bilingual-article > div:first-child p,
        .kb-article-hero p {
            color: #e0f2fe !important;
            margin: 0 !important;
            font-size: 15px !important;
            line-height: 1.6 !important;
        }
        .kb-bilingual-article code {
            background: #f1f5f9;
            color: #0369a1;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 13.5px;
            font-weight: 600;
        }
        .kb-bilingual-article pre {
            background: #0f172a;
            color: #f8fafc;
            padding: 14px 18px;
            border-radius: 8px;
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .kb-bilingual-article > div:first-child,
            .kb-article-body .kb-bilingual-article > div:first-child {
                padding: 18px 20px !important;
            }
            .kb-bilingual-article > div:first-child h2,
            .kb-article-body .kb-bilingual-article > div:first-child h2 {
                font-size: 18px !important;
            }
        }
        </style>

        <article class="kb-article-body">
            {$kbarticle.text}
        </article>

        {if !$kbarticle.voted}
            <hr>
            <h4>{lang key='knowledgebasehelpful'}</h4>
            <form action="{routePath('knowledgebase-article-view', {$kbarticle.id}, {$kbarticle.urlfriendlytitle})}" method="post" class="d-flex justify-content-between">
    <input type="hidden" name="token" value="{$token}" />
                <input type="hidden" name="useful" value="vote">
                <div>
                    <button class="btn btn-sm btn-secondary px-4" type="submit" name="vote" value="yes">
                        <i class="fas fa-thumbs-up"></i>
                        {lang key='knowledgebaseyes'}
                    </button>
                    <button class="btn btn-sm btn-secondary px-4" type="submit" name="vote" value="no">
                        <i class="fas fa-thumbs-down"></i>
                        {lang key='knowledgebaseno'}
                    </button>
                </div>
            </form>
        {/if}

    </div>
</div>

{* ==========================================================================
   PREVIOUS & NEXT ARTICLE NAVIGATION BUTTONS
   ========================================================================== *}
{if $prevArticle || $nextArticle}
    <div class="kb-article-nav-container my-4">
        <div class="row align-items-stretch">
            <div class="col-md-6 mb-3 mb-md-0">
                {if $prevArticle}
                    <a href="{$prevArticle.url}" class="kb-nav-card kb-nav-prev h-100" id="btnKbPrevArticle">
                        <div class="kb-nav-meta text-primary">
                            <i class="fas fa-arrow-left mr-2"></i> {lang key='previous'} Article
                        </div>
                        <div class="kb-nav-title">
                            {$prevArticle.title}
                        </div>
                    </a>
                {else}
                    <div class="kb-nav-card kb-nav-empty h-100 d-flex flex-column justify-content-center text-muted">
                        <small><i class="fas fa-check-circle text-success mr-1"></i> Beginning of {if $kbCategory.name}{$kbCategory.name}{else}Category{/if}</small>
                    </div>
                {/if}
            </div>
            <div class="col-md-6">
                {if $nextArticle}
                    <a href="{$nextArticle.url}" class="kb-nav-card kb-nav-next h-100 text-md-right" id="btnKbNextArticle">
                        <div class="kb-nav-meta text-primary justify-content-md-end">
                            Next Article <i class="fas fa-arrow-right ml-2"></i>
                        </div>
                        <div class="kb-nav-title">
                            {$nextArticle.title}
                        </div>
                    </a>
                {else}
                    <div class="kb-nav-card kb-nav-empty h-100 d-flex flex-column justify-content-center text-md-right text-muted">
                        <small><i class="fas fa-flag-checkered text-info mr-1"></i> End of {if $kbCategory.name}{$kbCategory.name}{else}Category{/if}</small>
                    </div>
                {/if}
            </div>
        </div>
    </div>
{/if}

{if $kbarticles}
    <div class="card">
        <div class="card-body">
            <h3 class="card-title m-0">
                <i class="fal fa-folder-open fa-fw"></i>
                {lang key='knowledgebaserelated'}
            </h3>
        </div>
        <div class="list-group list-group-flush">
            {foreach $kbarticles as $relatedArticle}
                <a href="{routePath('knowledgebase-article-view', {$relatedArticle.id}, {$relatedArticle.urlfriendlytitle})}" class="list-group-item kb-article-item" data-id="{$relatedArticle.id}">
                    <i class="fal fa-file-alt fa-fw text-black-50"></i>
                    {$relatedArticle.title}
                    {if $relatedArticle.editLink}
                        <button class="btn btn-sm btn-default show-on-card-hover" id="btnEditArticle-{$relatedArticle.id}" data-url="{$relatedArticle.editLink}" type="button">
                            {lang key="edit"}
                        </button>
                    {/if}
                    <small>{$relatedArticle.article|truncate:100:"..."}</small>
                </a>
            {foreachelse}
                <div class="list-group-item">
                    {lang key='knowledgebasenoarticles'}
                </div>
            {/foreach}
        </div>
    </div>
{/if}

<a href="{if $kbCategory.url}{$kbCategory.url}{else}javascript:history.go(-1){/if}" class="btn btn-default px-4">
    <i class="fas fa-arrow-left mr-1"></i> {if $kbCategory.name}Back to {$kbCategory.name}{else}{lang key='clientareabacklink'}{/if}
</a>

{if $kbarticle.editLink}
    <a href="{$kbarticle.editLink}" class="btn btn-default px-4 float-right">
        <i class="fas fa-pencil-alt fa-fw"></i>
        {lang key='edit'}
    </a>
{/if}
