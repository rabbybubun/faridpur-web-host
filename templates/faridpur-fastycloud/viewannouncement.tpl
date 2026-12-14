<div class="card">
    <div class="card-body">
        <h1>
            {$title}
            {if $twittertweet}
                <div class="float-right">
                    <a href="https://twitter.com/share" class="twitter-share-button" data-count="vertical" data-size="large" data-via="{$twitterusername}">
                        Tweet
                    </a>
                    <script src="https://platform.twitter.com/widgets.js"></script>
                </div>
            {/if}
        </h1>

        <ul class="list-inline">
            <li class="list-inline-item text-muted pr-3">
                <i class="far fa-calendar-alt fa-fw"></i>
                {$carbon->createFromTimestamp($timestamp)->format('l, jS F, Y')}
            </li>
            <li class="list-inline-item text-muted pr-3">
                <i class="far fa-clock fa-fw"></i>
                {$carbon->createFromTimestamp($timestamp)->format('H:ia')}
            </li>
        </ul>

        <div class="py-5">
            {$text}
        </div>

        {if $facebookrecommend}
            <div id="fb-root"></div>
            <script>
            {literal}
                (function(d, s, id) {
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) {
                        return;
                    }
                    js = d.createElement(s);
                    js.id = id;
                    js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0";
                    fjs.parentNode.insertBefore(js, fjs);
                }(document, 'script', 'facebook-jssdk'));
            {/literal}
            </script>
            <div class="fb-like" data-href="{fqdnRoutePath('announcement-view', $id, $urlfriendlytitle)}" data-send="true" data-width="450" data-show-faces="true" data-action="recommend">
            </div>
        {/if}
    </div>
</div>

{if $facebookcomments}
    <style>
    {literal}
    /* Keep comments card completely hidden off-screen by default */
    .fwh-fb-comments-card {
        transition: opacity 0.3s ease;
    }
    .fwh-fb-comments-card:not(.has-content) {
        position: absolute !important;
        left: -99999px !important;
        top: -99999px !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
        height: 0 !important;
        max-height: 0 !important;
        overflow: hidden !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
    }
    .fwh-fb-comments-card:not(.has-content) .card-body {
        padding: 0 !important;
        margin: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
    }

    /* Only show the box when real comments content (>30px) has actually rendered */
    .fwh-fb-comments-card.has-content {
        position: static !important;
        visibility: visible !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        margin-top: 1.5rem !important;
        margin-bottom: 1.5rem !important;
    }
    .fwh-fb-comments-card.has-content .card-body {
        padding: 1.5rem !important;
        height: auto !important;
        overflow: visible !important;
    }
    {/literal}
    </style>

    <div class="card fwh-fb-comments-card" id="fwh-fb-comments-card">
        <div class="card-body" id="fwh-fb-comments-container">
            <div id="fb-root"></div>
            <script>
            {literal}
                (function(d, s, id) {
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) {
                        return;
                    }
                    js = d.createElement(s);
                    js.id = id;
                    js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0";
                    fjs.parentNode.insertBefore(js, fjs);
                }(document, 'script', 'facebook-jssdk'));
            {/literal}
            </script>
            <div class="fb-comments" data-href="{fqdnRoutePath('announcement-view', $id, $urlfriendlytitle)}" data-numposts="5" data-width="100%"></div>
        </div>
    </div>

    <script>
    {literal}
    (function() {
        var card = document.getElementById('fwh-fb-comments-card');
        var container = document.getElementById('fwh-fb-comments-container');
        if (!card || !container) return;

        function checkRealContent() {
            var spans = container.querySelectorAll('span');
            var iframes = container.querySelectorAll('iframe');
            
            var foundRealContent = false;

            // Check if any span has actual positive rendered height > 30
            for (var i = 0; i < spans.length; i++) {
                var s = spans[i];
                var sStyleH = s.style.height || '';
                var sStyleW = s.style.width || '';
                // Facebook explicitly sets 0px when comments cannot be loaded or rendered
                if (sStyleH === '0px' || sStyleW === '0px') continue;
                
                var val = parseInt(sStyleH, 10);
                if (val > 30) {
                    foundRealContent = true;
                    break;
                }
            }

            // Check if any iframe has actual positive rendered height > 30
            if (!foundRealContent) {
                for (var j = 0; j < iframes.length; j++) {
                    var ifr = iframes[j];
                    var iStyleH = ifr.style.height || '';
                    var iStyleW = ifr.style.width || '';
                    if (iStyleH === '0px' || iStyleW === '0px') continue;
                    
                    var iVal = parseInt(iStyleH, 10);
                    if (iVal > 30) {
                        foundRealContent = true;
                        break;
                    }
                }
            }

            if (foundRealContent) {
                card.classList.add('has-content');
                card.style.display = '';
            } else {
                card.classList.remove('has-content');
            }
        }

        // Run check immediately
        checkRealContent();

        // Observe DOM attribute/subtree changes inside container
        if (window.MutationObserver) {
            var observer = new MutationObserver(function() {
                checkRealContent();
            });
            observer.observe(container, {
                childList: true,
                subtree: true,
                attributes: true,
                attributeFilter: ['style', 'height', 'width', 'class']
            });
        }

        // Poll periodically to catch async load/resize from Facebook SDK
        var ticks = 0;
        var poller = setInterval(function() {
            checkRealContent();
            ticks++;
            if (ticks > 25 || card.classList.contains('has-content')) {
                clearInterval(poller);
                // If after 5 seconds still no real content, hide completely with display: none
                if (!card.classList.contains('has-content')) {
                    card.style.display = 'none';
                }
            }
        }, 200);

        if (window.FB && window.FB.Event && window.FB.Event.subscribe) {
            window.FB.Event.subscribe('xfbml.render', function() {
                setTimeout(checkRealContent, 100);
            });
        }
    })();
    {/literal}
    </script>
{/if}

<a href="{routePath('announcement-index')}" class="btn btn-default px-4">
    {lang key='clientareabacklink'}
</a>

{if $editLink}
    <a href="{$editLink}" class="btn btn-default px-4 float-right">
        <i class="fas fa-pencil-alt fa-fw"></i>
        {lang key='edit'}
    </a>
{/if}
