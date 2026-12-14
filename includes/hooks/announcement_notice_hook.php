<?php
/**
 * Announcement Notice Ticker Hook
 * Adds "Notice: [ ]" checkbox in WHMCS Admin Announcement editor
 * and displays scrolling top header ticker on frontend.
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use Illuminate\Database\Capsule\Manager as Capsule;

// 1. Ensure `is_notice` column exists in `tblannouncements`
try {
    if (Capsule::schema()->hasTable('tblannouncements') && !Capsule::schema()->hasColumn('tblannouncements', 'is_notice')) {
        Capsule::schema()->table('tblannouncements', function ($table) {
            $table->tinyInteger('is_notice')->default(0)->after('published');
        });
    }
} catch (\Exception $e) {
    // Graceful fallback
}

// 2. Admin UI: Inject "Notice: [ ]" checkbox in supportannouncements.php?action=manage
add_hook('AdminAreaFooterOutput', 1, function ($vars) {
    $script = '';
    $filename = $vars['filename'] ?? '';
    
    // Check if we are on the announcements management page
    if ($filename === 'supportannouncements' && isset($_REQUEST['action']) && $_REQUEST['action'] === 'manage') {
        $announcementId = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
        $isNotice = 0;
        if ($announcementId > 0) {
            try {
                $ann = Capsule::table('tblannouncements')->where('id', $announcementId)->first();
                if ($ann && !empty($ann->is_notice)) {
                    $isNotice = 1;
                }
            } catch (\Exception $e) {}
        }

        $checkedAttr = $isNotice ? 'checked="checked"' : '';

        $script = '
        <script>
        jQuery(document).ready(function($) {
            // Find the published checkbox in the form
            var publishedCheckbox = $("input[name=\"published\"]");
            if (publishedCheckbox.length) {
                var noticeHtml = \'<span style="margin-left: 28px; font-weight: 600; color: #dc2626; display: inline-flex; align-items: center; gap: 6px;">\' +
                    \'<span>Notice:</span>\' +
                    \'<input type="checkbox" name="is_notice" id="fieldIsNotice" value="1" ' . $checkedAttr . ' style="margin: 0; width: 18px; height: 18px; cursor: pointer;" />\' +
                    \'</span>\';
                
                // Insert directly after published checkbox or its container
                publishedCheckbox.parent().append(noticeHtml);
            }
        });
        </script>
        ';
    }

    return $script;
});

// 3. Save Hook: Save `is_notice` when announcement is created or edited
add_hook('AnnouncementAdd', 1, function ($vars) {
    $announcementId = $vars['announcementid'] ?? 0;
    if ($announcementId > 0) {
        $isNotice = !empty($_POST['is_notice']) ? 1 : 0;
        try {
            Capsule::table('tblannouncements')->where('id', $announcementId)->update([
                'is_notice' => $isNotice
            ]);
        } catch (\Exception $e) {}
    }
});

add_hook('AnnouncementEdit', 1, function ($vars) {
    $announcementId = $vars['announcementid'] ?? 0;
    if ($announcementId > 0) {
        $isNotice = !empty($_POST['is_notice']) ? 1 : 0;
        try {
            Capsule::table('tblannouncements')->where('id', $announcementId)->update([
                'is_notice' => $isNotice
            ]);
        } catch (\Exception $e) {}
    }
});

// 4. Frontend Hook: Fetch active notices and expose to Smarty
add_hook('ClientAreaPage', 2, function ($vars) {
    $notices = [];
    try {
        if (Capsule::schema()->hasTable('tblannouncements') && Capsule::schema()->hasColumn('tblannouncements', 'is_notice')) {
            $rows = Capsule::table('tblannouncements')
                ->where('published', 1)
                ->where('is_notice', 1)
                ->orderBy('date', 'desc')
                ->get();

            foreach ($rows as $row) {
                // Generate URL-friendly title for WHMCS SEO URLs
                $cleanTitle = strtolower(preg_replace('/[^a-zA-Z0-9\x{0980}-\x{09FF}]+/u', '-', trim($row->title)));
                $cleanTitle = trim($cleanTitle, '-');

                $notices[] = [
                    'id' => (int)$row->id,
                    'title' => $row->title,
                    'date' => $row->date,
                    'url' => 'announcements.php?id=' . $row->id,
                    'fallback_url' => 'announcements.php?id=' . $row->id,
                ];
            }
        }
    } catch (\Exception $e) {}

    return [
        'headerNoticeAnnouncements' => $notices,
    ];
});
