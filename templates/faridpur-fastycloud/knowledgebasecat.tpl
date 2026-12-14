<form role="form" method="post" action="{routePath('knowledgebase-search')}" class="mb-4">
    <input type="hidden" name="token" value="{$token}" />
    <div class="input-group input-group-lg kb-search">
        <input type="text" id="inputKnowledgebaseSearch" name="search" class="form-control font-weight-light" placeholder="{lang key='clientHomeSearchKb'}" value="{$searchterm}" />
        <div class="input-group-append">
            <button type="submit" id="btnKnowledgebaseSearch" class="btn btn-primary btn-input-padded-responsive">
                {lang key='search'}
            </button>
        </div>
    </div>
</form>

{if $kbcats}
    <div class="row">
        {foreach $kbcats as $category}
            <div class="col-xl-6">
                <div class="card kb-category mb-4">
                    <a href="{routePath('knowledgebase-category-view', {$category.id}, {$category.urlfriendlyname})}" class="card-body" data-id="{$category.id}">
                        <span class="h5 m-0">
                            <span class="badge badge-info float-right">
                                {lang key="knowledgebase.numArticle{if $category.numarticles != 1}s{/if}" num=$category.numarticles}
                            </span>
                            <i class="fal fa-folder fa-fw"></i>
                            {$category.name}
                            {if $category.editLink}
                                <button class="btn btn-sm btn-default show-on-card-hover" id="btnEditCategory-{$category.id}" data-url="{$category.editLink}" type="button">
                                    {lang key="edit"}
                                </button>
                            {/if}
                        </span>
                        <p class="m-0 text-muted"><small>{$category.description}</small></p>
                    </a>
                </div>
            </div>
        {/foreach}
    </div>
{/if}

{if $kbarticles || !$kbcats}
    <div class="card mb-4" id="kbArticlesCard">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3">
            <h3 class="card-title m-0 h5 font-weight-bold d-flex align-items-center">
                <i class="fal fa-folder-open text-primary mr-2"></i>
                {if $tag}
                    {lang key='kbviewingarticlestagged'} '{$tag}'
                {else}
                    {lang key='knowledgebasearticles'}
                {/if}
                <span class="badge badge-pill badge-primary ml-2" id="kbArticlesCountBadge">{count($kbarticles)}</span>
            </h3>
            {if count($kbarticles) > 5}
                <div class="kb-category-filter-wrap mt-2 mt-sm-0 d-flex align-items-center">
                    <div class="input-group input-group-sm mr-2" style="width: 220px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" id="kbFilterInput" class="form-control border-left-0" placeholder="Filter articles..." autocomplete="off">
                    </div>
                    <select id="kbPageSizeSelect" class="form-control form-control-sm" style="width: 105px;">
                        <option value="10" selected>10 / page</option>
                        <option value="20">20 / page</option>
                        <option value="all">Show all</option>
                    </select>
                </div>
            {/if}
        </div>
        <div class="list-group list-group-flush" id="kbArticlesList">
            {foreach $kbarticles as $kbarticle}
                <a href="{routePath('knowledgebase-article-view', {$kbarticle.id}, {$kbarticle.urlfriendlytitle})}" class="list-group-item kb-article-item" data-id="{$kbarticle.id}">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <div class="kb-item-main">
                            <i class="fal fa-file-alt fa-fw text-primary mr-2"></i>
                            <span class="kb-item-title font-weight-bold">{$kbarticle.title}</span>
                        </div>
                        {if $kbarticle.editLink}
                            <button class="btn btn-sm btn-default show-on-card-hover" id="btnEditArticle-{$kbarticle.id}" data-url="{$kbarticle.editLink}" type="button">
                                {lang key="edit"}
                            </button>
                        {/if}
                    </div>
                    <small class="text-muted d-block mt-1 pl-4">{$kbarticle.article|strip_tags|truncate:110:"..."}</small>
                </a>
            {foreachelse}
                <div class="list-group-item text-center py-4 text-muted">
                    <i class="fal fa-info-circle fa-2x mb-2 d-block text-black-50"></i>
                    {lang key='knowledgebasenoarticles'}
                </div>
            {/foreach}
        </div>

        {* Pagination Footer *}
        <div class="card-footer bg-light py-3" id="kbPaginationFooter" style="display: none;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-md-0" id="kbPaginationSummary">
                    Showing 1 to 10 of {count($kbarticles)} articles
                </div>
                <nav aria-label="Knowledgebase pagination">
                    <ul class="pagination pagination-sm m-0 justify-content-center" id="kbPaginationNav">
                        <!-- Dynamic page items injected by JS -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
{/if}

<a href="javascript:history.go(-1)" class="btn btn-default px-4">
    <i class="fas fa-arrow-left mr-1"></i> {lang key='clientareabacklink'}
</a>

{if $kbcurrentcat.editLink}
    <a href="{$kbcurrentcat.editLink}" class="btn btn-default px-4 float-right">
        <i class="fas fa-pencil-alt fa-fw"></i>
        {lang key='edit'}
    </a>
{/if}

<script>
document.addEventListener('DOMContentLoaded', function() {
    var articlesContainer = document.getElementById('kbArticlesList');
    if (!articlesContainer) return;

    var allArticles = Array.prototype.slice.call(articlesContainer.querySelectorAll('.kb-article-item'));
    if (!allArticles || allArticles.length === 0) return;

    var filterInput = document.getElementById('kbFilterInput');
    var pageSizeSelect = document.getElementById('kbPageSizeSelect');
    var paginationFooter = document.getElementById('kbPaginationFooter');
    var paginationNav = document.getElementById('kbPaginationNav');
    var paginationSummary = document.getElementById('kbPaginationSummary');
    var countBadge = document.getElementById('kbArticlesCountBadge');

    var currentPage = 1;
    var pageSize = 10;
    var activeArticles = allArticles.slice();

    // Check initial hash/url for page
    function getInitialPage() {
        var match = window.location.hash.match(/page[=-]?(\d+)/i);
        if (match && match[1]) {
            return parseInt(match[1], 10);
        }
        var urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('page')) {
            var p = parseInt(urlParams.get('page'), 10);
            if (!isNaN(p) && p > 0) return p;
        }
        return 1;
    }

    currentPage = getInitialPage();

    function filterArticles() {
        var query = filterInput ? filterInput.value.trim().toLowerCase() : '';
        activeArticles = allArticles.filter(function(el) {
            if (!query) return true;
            var text = el.textContent.toLowerCase();
            return text.indexOf(query) !== -1;
        });

        if (countBadge) {
            countBadge.textContent = activeArticles.length;
        }

        currentPage = 1;
        render();
    }

    function render() {
        var total = activeArticles.length;
        var effectivePageSize = pageSize === 'all' ? total : parseInt(pageSize, 10);
        var totalPages = Math.ceil(total / effectivePageSize) || 1;

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }
        if (currentPage < 1) {
            currentPage = 1;
        }

        var startIdx = (currentPage - 1) * effectivePageSize;
        var endIdx = startIdx + effectivePageSize;
        if (endIdx > total) endIdx = total;

        // Hide all articles first
        allArticles.forEach(function(el) {
            el.style.display = 'none';
        });

        // Show only active articles for current page
        for (var i = startIdx; i < endIdx; i++) {
            if (activeArticles[i]) {
                activeArticles[i].style.display = 'block';
            }
        }

        // Render Pagination Controls
        if (total > 0 && totalPages > 1 && pageSize !== 'all') {
            paginationFooter.style.display = 'block';

            if (paginationSummary) {
                paginationSummary.innerHTML = 'Showing <strong>' + (startIdx + 1) + '</strong> to <strong>' + endIdx + '</strong> of <strong>' + total + '</strong> articles';
            }

            var html = '';

            // Previous Button
            var prevDisabled = (currentPage === 1) ? ' disabled' : '';
            html += '<li class="page-item' + prevDisabled + '">';
            html += '<a class="page-link" href="#page-' + (currentPage - 1) + '" data-page="' + (currentPage - 1) + '" aria-label="Previous">&laquo; Prev</a>';
            html += '</li>';

            // Page numbers logic (sliding window with ellipsis)
            var startPage = Math.max(1, currentPage - 2);
            var endPage = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                html += '<li class="page-item"><a class="page-link" href="#page-1" data-page="1">1</a></li>';
                if (startPage > 2) {
                    html += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                }
            }

            for (var p = startPage; p <= endPage; p++) {
                var activeClass = (p === currentPage) ? ' active' : '';
                html += '<li class="page-item' + activeClass + '">';
                html += '<a class="page-link" href="#page-' + p + '" data-page="' + p + '">' + p + '</a>';
                html += '</li>';
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    html += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                }
                html += '<li class="page-item"><a class="page-link" href="#page-' + totalPages + '" data-page="' + totalPages + '">' + totalPages + '</a></li>';
            }

            // Next Button
            var nextDisabled = (currentPage === totalPages) ? ' disabled' : '';
            html += '<li class="page-item' + nextDisabled + '">';
            html += '<a class="page-link" href="#page-' + (currentPage + 1) + '" data-page="' + (currentPage + 1) + '" aria-label="Next">Next &raquo;</a>';
            html += '</li>';

            paginationNav.innerHTML = html;

        } else {
            if (total > 0 && paginationSummary) {
                paginationSummary.innerHTML = 'Showing all <strong>' + total + '</strong> articles';
                paginationNav.innerHTML = '';
                paginationFooter.style.display = (total > 5) ? 'block' : 'none';
            } else {
                paginationFooter.style.display = 'none';
            }
        }
    }

    // Event listener for pagination clicks
    if (paginationNav) {
        paginationNav.addEventListener('click', function(e) {
            var target = e.target.closest('a[data-page]');
            if (!target) return;
            e.preventDefault();

            var targetPage = parseInt(target.getAttribute('data-page'), 10);
            if (!isNaN(targetPage) && targetPage > 0 && targetPage !== currentPage) {
                currentPage = targetPage;
                try {
                    history.replaceState(null, null, '#page-' + currentPage);
                } catch(err) {}

                render();

                // Smooth scroll to top of card
                var card = document.getElementById('kbArticlesCard');
                if (card) {
                    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    }

    // Event listener for filter input
    if (filterInput) {
        filterInput.addEventListener('input', filterArticles);
    }

    // Event listener for page size select
    if (pageSizeSelect) {
        pageSizeSelect.addEventListener('change', function() {
            pageSize = this.value;
            currentPage = 1;
            render();
        });
    }

    // Initial render
    render();
});
</script>
