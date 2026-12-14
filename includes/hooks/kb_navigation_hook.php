<?php
/**
 * Faridpur Fastycloud Knowledgebase Navigation Hook
 * Automatically provides Previous & Next article navigation data and category context
 * for knowledgebasearticle.tpl
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use Illuminate\Database\Capsule\Manager as Capsule;

add_hook('ClientAreaPage', 2, function ($vars) {
    // Only execute when viewing a knowledgebase article
    $isKbArticle = false;
    $articleId = 0;

    if (!empty($vars['templatefile']) && $vars['templatefile'] === 'knowledgebasearticle') {
        $isKbArticle = true;
    }

    if (!empty($vars['kbarticle']['id'])) {
        $articleId = (int)$vars['kbarticle']['id'];
        $isKbArticle = true;
    } elseif (!empty($_REQUEST['id']) && $isKbArticle) {
        $articleId = (int)$_REQUEST['id'];
    }

    if (!$isKbArticle || $articleId <= 0) {
        return [];
    }

    try {
        // 1. Find category for this article
        $link = Capsule::table('tblknowledgebaselinks')
            ->where('articleid', $articleId)
            ->first();
            
        $catId = $link ? (int)$link->categoryid : 0;
        $catName = '';
        $catUrl = '/index.php?rp=/knowledgebase';
        
        if ($catId > 0) {
            $cat = Capsule::table('tblknowledgebasecats')->where('id', $catId)->first();
            if ($cat) {
                $catName = $cat->name;
                $catSlug = preg_replace('/[^a-zA-Z0-9\p{Bengali}]+/u', '-', $cat->name);
                $catSlug = trim($catSlug, '-');
                $catUrl = "/index.php?rp=/knowledgebase/{$catId}/{$catSlug}";
            }
        }

        // 2. Fetch all articles in the same category
        if ($catId > 0) {
            $articles = Capsule::table('tblknowledgebase')
                ->join('tblknowledgebaselinks', 'tblknowledgebase.id', '=', 'tblknowledgebaselinks.articleid')
                ->where('tblknowledgebaselinks.categoryid', $catId)
                ->where('tblknowledgebase.parentid', 0)
                ->select('tblknowledgebase.id', 'tblknowledgebase.title')
                ->orderBy('tblknowledgebase.order', 'asc')
                ->orderBy('tblknowledgebase.id', 'asc')
                ->get();
        } else {
            // Fallback: all root articles
            $articles = Capsule::table('tblknowledgebase')
                ->where('parentid', 0)
                ->select('id', 'title')
                ->orderBy('order', 'asc')
                ->orderBy('id', 'asc')
                ->get();
        }

        $prev = null;
        $next = null;
        $currIndex = -1;

        foreach ($articles as $idx => $art) {
            if ((int)$art->id === $articleId) {
                $currIndex = $idx;
                break;
            }
        }

        if ($currIndex > 0 && isset($articles[$currIndex - 1])) {
            $prev = $articles[$currIndex - 1];
        }
        if ($currIndex !== -1 && isset($articles[$currIndex + 1])) {
            $next = $articles[$currIndex + 1];
        }

        // Helper to format article return array
        $formatArticle = function ($art) {
            if (!$art) {
                return null;
            }
            $slug = preg_replace('/[^a-zA-Z0-9\p{Bengali}]+/u', '-', $art->title);
            $slug = trim($slug, '-');
            if (empty($slug)) {
                $slug = 'article';
            }
            return [
                'id' => (int)$art->id,
                'title' => $art->title,
                'urlfriendlytitle' => $slug,
                'url' => "/index.php?rp=/knowledgebase/{$art->id}/{$slug}.html"
            ];
        };

        return [
            'prevArticle' => $formatArticle($prev),
            'nextArticle' => $formatArticle($next),
            'kbCategory' => [
                'id' => $catId,
                'name' => $catName,
                'url' => $catUrl
            ],
            'articlePosition' => [
                'current' => $currIndex >= 0 ? $currIndex + 1 : 1,
                'total' => count($articles)
            ]
        ];

    } catch (\Throwable $e) {
        // Fail silently so customer experience is never disrupted
        return [];
    }
});
