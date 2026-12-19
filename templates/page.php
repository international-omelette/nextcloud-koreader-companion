<?php
style('koreader_companion', 'books');

// Nextcloud <= 32 ships jQuery in core; 33+ does not, so bundle our own there.
if (\OCP\Util::getVersion()[0] >= 33) {
    script('koreader_companion', 'jquery.min');
}
script('koreader_companion', 'koreader');
script('koreader_companion', 'upload');

/** @var \OCP\IL10N $l */
/** @var array $_ */
$userTimezone = $_['user_timezone'] ?? date_default_timezone_get();

?>
<div id="app">
    <div id="app-navigation">
        <!-- Primary action button -->
        <div id="app-navigation-new">
            <button id="new-book-btn" class="primary"><span class="icon icon-add"></span> <?php p($l->t('Upload Books')); ?></button>
        </div>
        
        <!-- Navigation menu -->
        <ul>
            <li data-section="books" class="nav-entry active">
                <a href="#books"><span class="icon icon-category-office"></span> <?php p($l->t('Library')); ?></a>
            </li>
            <li data-section="settings" class="nav-entry">
                <a href="#settings"><span class="icon icon-settings"></span> <?php p($l->t('Settings')); ?></a>
            </li>
            <li data-section="sync" class="nav-entry">
                <a href="#sync"><span class="icon icon-contact"></span> <?php p($l->t('Sync Settings')); ?></a>
            </li>
            <li data-section="opds" class="nav-entry">
                <a href="#opds"><span class="icon icon-external"></span> <?php p($l->t('OPDS Access')); ?></a>
            </li>
        </ul>
    </div>
    
    <!-- Content area -->
    <div id="app-content">
        <!-- Books Section (default active) -->
        <div id="books-section" class="content-section active">
            <?php if (empty($_['books'])): ?>
                <div class="ebooks-empty">
                    <span class="icon icon-category-office icon-book"></span>
                    <h2><?php p($l->t('No books found')); ?></h2>
                    <p><?php p($l->t('Add some EPUB, PDF, CBR, or MOBI files to your eBooks folder to get started.')); ?></p>
                </div>
            <?php else: ?>
                <div class="header-wrapper">
                    <!-- Search Bar -->
                    <div class="ebooks-search-container">
                        <div class="search-wrapper">
                            <span class="search-icon">
                                <svg width="20" height="20" viewBox="0 -0.5 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 10.7655C5.50003 8.01511 7.44296 5.64777 10.1405 5.1113C12.8381 4.57483 15.539 6.01866 16.5913 8.55977C17.6437 11.1009 16.7544 14.0315 14.4674 15.5593C12.1804 17.0871 9.13257 16.7866 7.188 14.8415C6.10716 13.7604 5.49998 12.2942 5.5 10.7655Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M17.029 16.5295L19.5 19.0005" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <div class="search-divider"></div>
                            <input type="search" 
                                   id="books-search" 
                                   placeholder="<?php p($l->t('Search by title or author...')); ?>" 
                                   class="search-input">
                        </div>
                        <div class="search-results-info" id="search-results-info" style="display: none;"></div>
                    </div>
                </div>
                
                <div class="ebooks-table-container" id="books-container">
                    <div class="ebooks-table-wrapper">
                        <table class="ebooks-table">
                            <thead>
                                <tr>
                                    <th class="col-icon"></th>
                                    <th class="col-title"><?php p($l->t('Title')); ?></th>
                                    <th class="col-author"><?php p($l->t('Author')); ?></th>
                                    <th class="col-year"><?php p($l->t('Year')); ?></th>
                                    <th class="col-language"><?php p($l->t('Language')); ?></th>
                                    <th class="col-publisher"><?php p($l->t('Publisher')); ?></th>
                                    <th class="col-format"><?php p($l->t('Format')); ?></th>
                                    <th class="col-size"><?php p($l->t('Size')); ?></th>
                                    <th class="col-progress"><?php p($l->t('Progress')); ?></th>
                                    <th class="col-last-sync"><?php p($l->t('Last Sync')); ?></th>
                                    <th class="col-actions"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_['books'] as $book): ?>
                                    <tr class="book-row" data-format="<?php p($book['format']); ?>">
                                        <td class="book-icon-cell">
                                            <span class="book-icon-table"><span class="icon <?php p($book['format'] === 'cbr' ? 'icon-file-zip' : ($book['format'] === 'pdf' ? 'icon-file-pdf' : ($book['format'] === 'mobi' ? 'icon-file' : 'icon-file-epub'))); ?>"></span></span>
                                        </td>
                                        <td class="book-title-cell">
                                            <div class="book-title-wrapper">
                                                <span class="book-title" title="<?php p($book['title']); ?>"><?php p($book['title']); ?></span>
                                                <?php if (($book['status'] ?? 'ok') === 'failed'): ?>
                                                    <?php $failedTitle = 'Metadata extraction failed' . (!empty($book['failed_at']) ? ', last tried ' . $book['failed_at'] : ''); ?>
                                                    <span class="status-badge status-failed" title="<?php p($failedTitle); ?>">!</span>
                                                <?php endif; ?>
                                                <?php if ($book['format'] === 'cbr' && (!empty($book['series']) || !empty($book['issue']))): ?>
                                                    <div class="comic-info">
                                                        <?php if (!empty($book['series'])): ?>
                                                            <span class="comic-series-small"><?php p($book['series']); ?></span>
                                                        <?php endif; ?>
                                                        <?php if (!empty($book['issue'])): ?>
                                                            <span class="comic-issue-small">#<?php p($book['issue']); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="book-author-cell">
                                            <span class="book-author"><?php p($book['author'] ?: '-'); ?></span>
                                        </td>
                                        <td class="book-year-cell">
                                            <span class="book-year"><?php 
                                                $yearDisplay = '-';
                                                if ($book['publication_date']) {
                                                    // Extract year from publication_date (YYYY-MM-DD format)
                                                    if (preg_match('/^(\d{4})-/', $book['publication_date'], $matches)) {
                                                        $yearDisplay = $matches[1];
                                                    } else {
                                                        $yearDisplay = $book['publication_date'];
                                                    }
                                                }
                                                p($yearDisplay);
                                            ?></span>
                                        </td>
                                        <td class="book-language-cell">
                                            <span class="book-language"><?php p($book['language'] ?: '-'); ?></span>
                                        </td>
                                        <td class="book-publisher-cell">
                                            <span class="book-publisher"><?php p($book['publisher'] ?: '-'); ?></span>
                                        </td>
                                        <td class="book-format-cell">
                                            <span class="format-badge format-<?php p($book['format']); ?>"><?php p(strtoupper($book['format'])); ?></span>
                                        </td>
                                        <td class="book-size-cell">
                                            <span class="book-size"><?php p(\OCP\Util::humanFileSize($book['size'])); ?></span>
                                        </td>
                                        <td class="book-progress-cell">
                                            <?php if (isset($book['progress']) && $book['progress']): ?>
                                                <?php
                                                    $progressTooltip = number_format($book['progress']['percentage'], 1) . '% complete on ' . $book['progress']['device'];
                                                    if (!empty($book['progress']['updated_at'])) {
                                                        $utcTime = new DateTime($book['progress']['updated_at'], new DateTimeZone('UTC'));
                                                        $userTime = clone $utcTime;
                                                        $userTime->setTimezone(new DateTimeZone($userTimezone));
                                                        $progressTooltip .= ' (last sync: ' . $userTime->format('M j, Y H:i') . ')';
                                                    }
                                                ?>
                                                <div class="progress-compact" 
                                                     title="<?php p($progressTooltip); ?>">
                                                    <div class="progress-bar-small">
                                                        <div class="progress-fill" style="width: <?php p($book['progress']['percentage']); ?>%"></div>
                                                    </div>
                                                    <div class="progress-text">
                                                        <span class="progress-percentage"><?php p(number_format($book['progress']['percentage'], 0)); ?>%</span>
                                                        <?php if (!empty($book['progress']['device'])): ?>
                                                            <span class="progress-device"><?php p(substr($book['progress']['device'], 0, 8)); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="no-progress">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="book-last-sync-cell">
                                            <?php if (isset($book['progress']) && $book['progress'] && !empty($book['progress']['updated_at'])): ?>
                                                <?php
                                                    $utcTime = new DateTime($book['progress']['updated_at'], new DateTimeZone('UTC'));
                                                    $userTime = clone $utcTime;
                                                    $userTime->setTimezone(new DateTimeZone($userTimezone));
                                                ?>
                                                <span class="last-sync-time" title="<?php p($userTime->format('Y-m-d H:i:s T')); ?>">
                                                    <?php p($userTime->format('M j, Y')); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="no-sync">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="book-actions-cell">
                                            <button class="action-btn edit-metadata-btn"
                                                    data-book-id="<?php p($book['id']); ?>"
                                                    data-title="<?php p($book['title']); ?>"
                                                    data-author="<?php p($book['author']); ?>"
                                                    data-format="<?php p($book['format']); ?>"
                                                    data-series="<?php p($book['series'] ?? ''); ?>"
                                                    data-issue="<?php p($book['issue'] ?? ''); ?>"
                                                    data-volume="<?php p($book['volume'] ?? ''); ?>"
                                                    data-publication-date="<?php 
                                                        $dateForEdit = $book['publication_date'] ?? '';
                                                        // Extract year from publication_date for editing (YYYY-MM-DD -> YYYY)
                                                        if ($dateForEdit && preg_match('/^(\d{4})-/', $dateForEdit, $matches)) {
                                                            $dateForEdit = $matches[1];
                                                        }
                                                        p($dateForEdit);
                                                    ?>"
                                                    data-language="<?php p($book['language'] ?? ''); ?>"
                                                    data-publisher="<?php p($book['publisher'] ?? ''); ?>"
                                                    data-description="<?php p($book['description'] ?? ''); ?>"
                                                    data-tags="<?php p($book['tags'] ?? ''); ?>"
                                                    title="<?php p($l->t('Edit metadata')); ?>"><span class="icon icon-edit"></span></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Settings Section -->
        <div id="settings-section" class="content-section">
            <div class="header-wrapper">
                <h2><?php p($l->t('Settings')); ?></h2>
            </div>

            <div class="connection-section">
                <h3><?php p($l->t('Library Configuration')); ?></h3>
                <p><?php p($l->t('Configure your personal ebook library settings.')); ?></p>

                <div class="setting-row">
                    <label for="ebooks-folder"><?php p($l->t('eBooks Folder:')); ?></label>
                    <div class="setting-input-group">
                        <input type="text" id="ebooks-folder" name="folder" placeholder="eBooks" value="" readonly>
                        <button id="browse-folder-btn" class="btn secondary"><?php p($l->t('Browse')); ?></button>
                    </div>
                    <small class="form-help"><?php p($l->t('Browse and select the folder where your ebooks are stored')); ?></small>

                    <div id="folder-change-confirmation" class="info-container" style="display: none;">
                        <span class="icon icon-info"></span>
                        <div class="info-content">
                            <strong><?php p($l->t('Folder Change Behavior:')); ?></strong>
                            <p><?php p($l->t('When you change folders, your book library index will be automatically cleared and rebuilt from the new location. However, your reading progress is preserved and will automatically reconnect to the same books based on their content fingerprint (MD5 hash), even if they are in a different folder.')); ?></p>
                            <div class="folder-change-actions">
                                <button id="save-folder-btn" class="btn primary"><?php p($l->t('Confirm change')); ?></button>
                                <button id="cancel-folder-btn" class="btn secondary"><?php p($l->t('Cancel')); ?></button>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="setting-row">
                    <label>
                        <input type="checkbox" id="auto-rename" name="auto_rename" value="yes">
                        <span><?php p($l->t('Auto-rename files based on metadata')); ?></span>
                    </label>
                    <small class="form-help"><?php p($l->t('Automatically rename uploaded files using title and author information')); ?></small>

                    <div id="auto-rename-confirmation" class="info-container" style="display: none;">
                        <span class="icon icon-info"></span>
                        <div class="info-content">
                            <strong><?php p($l->t('Auto-rename Activation:')); ?></strong>
                            <p><?php p($l->t('Enabling auto-rename will immediately rename ALL existing books in your library to the standardized format: "Author - Title.ext" or "Author - Title (Year).ext" if year is available. Original filenames will not be preserved. This action cannot be undone.')); ?></p>
                            <p><strong><?php p($l->t('Format examples:')); ?></strong> <code>F. Scott Fitzgerald - The Great Gatsby (1925).epub</code> or <code>Jane Doe - My Book.pdf</code></p>
                            <div class="folder-change-actions">
                                <button id="confirm-auto-rename-btn" class="btn primary"><?php p($l->t('Enable and rename all books')); ?></button>
                                <button id="cancel-auto-rename-btn" class="btn secondary"><?php p($l->t('Cancel')); ?></button>
                            </div>
                        </div>
                    </div>

                    <!-- Progress indicator -->
                    <div id="batch-progress" class="progress-container" style="display: none;">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 0%"></div>
                        </div>
                        <div class="progress-text">Processing...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sync Settings Section -->
        <div id="sync-section" class="content-section">
            <div class="header-wrapper">
                <h2><?php p($l->t('Sync Settings')); ?></h2>
            </div>
            
            <!-- KOReader Sync Setup -->
            <div class="connection-section">
                <h3><?php p($l->t('KOReader Sync Setup')); ?></h3>
                <p><?php p($l->t('Set up a custom password for KOReader reading progress synchronization.')); ?></p>
                
                <div class="setting-row">
                    <label><?php p($l->t('Sync URL:')); ?></label>
                    <div class="url-display">
                        <input type="text" readonly value="<?php p($_['connection_info']['koreader_sync_url']); ?>" class="selectable-input">
                        <button data-copy-text="<?php p($_['connection_info']['koreader_sync_url']); ?>" class="copy-btn">
                            <span class="icon icon-clippy"></span>
                        </button>
                    </div>
                </div>
                
                <div class="setting-row">
                    <label><?php p($l->t('Username:')); ?></label>
                    <div class="url-display">
                        <input type="text" readonly value="<?php p($_['user_id']); ?>" class="selectable-input">
                        <button data-copy-text="<?php p($_['user_id']); ?>" class="copy-btn">
                            <span class="icon icon-clippy"></span>
                        </button>
                    </div>
                    <small class="form-help"><?php p($l->t('Use your Nextcloud username')); ?></small>
                </div>
                
                <!-- KOReader Password Management -->
                <div id="koreader-password-section">
                    <div id="no-koreader-password" style="display: <?php p($_['connection_info']['has_koreader_password'] ? 'none' : 'block'); ?>;">
                        <div class="setting-row">
                            <label for="koreader-password-create"><?php p($l->t('Set Sync Password:')); ?></label>
                            <div class="password-input-group">
                                <input type="password" id="koreader-password-create" placeholder="<?php p($l->t('Enter password for KOReader sync')); ?>">
                                <button type="button" class="password-toggle" data-target="koreader-password-create" title="<?php p($l->t('Show/Hide password')); ?>">
                                    <span class="icon icon-toggle"></span>
                                </button>
                            </div>
                            <small class="form-help"><?php p($l->t('This password is only for KOReader sync (separate from your Nextcloud password)')); ?></small>
                        </div>
                        <button id="set-koreader-password-btn" class="btn primary" disabled><?php p($l->t('Set Sync Password')); ?></button>
                    </div>

                    <div id="has-koreader-password" style="display: <?php p($_['connection_info']['has_koreader_password'] ? 'block' : 'none'); ?>;">
                        <div class="setting-row">
                            <label><?php p($l->t('Sync Password:')); ?></label>
                            <div class="password-display-group">
                                <input type="password" readonly id="koreader-password-display" class="selectable-input">
                                <button type="button" class="password-toggle" data-target="koreader-password-display" title="<?php p($l->t('Show/Hide password')); ?>">
                                    <span class="icon icon-toggle"></span>
                                </button>
                                <button data-copy-target="koreader-password-display" class="copy-btn">
                                    <span class="icon icon-clippy"></span>
                                </button>
                                <button id="show-koreader-password-reset-btn" class="reset-btn"><?php p($l->t('Change Password')); ?></button>
                            </div>
                            <small class="form-help"><?php p($l->t('Use this password in KOReader sync settings')); ?></small>
                        </div>
                        
                        <!-- Password reset form (hidden by default) -->
                        <div id="koreader-password-reset-form" class="setting-row" style="display: none;">
                            <label><?php p($l->t('New Sync Password:')); ?></label>
                            <div class="password-input-group">
                                <input type="password" id="new-koreader-password" placeholder="<?php p($l->t('Enter new sync password')); ?>">
                                <button type="button" class="password-toggle" data-target="new-koreader-password" title="<?php p($l->t('Show/Hide password')); ?>">
                                    <span class="icon icon-toggle"></span>
                                </button>
                            </div>
                            <div class="form-actions">
                                <button id="reset-koreader-password-btn" class="btn primary" disabled><?php p($l->t('Update Password')); ?></button>
                                <button id="cancel-koreader-password-reset-btn" class="btn secondary"><?php p($l->t('Cancel')); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Setup Instructions for KOReader -->
            <div class="connection-section">
                <h3><?php p($l->t('Setup Instructions')); ?></h3>
                <div class="setup-instructions">
                    <h4><?php p($l->t('For KOReader:')); ?></h4>
                    <ol>
                        <li><?php p($l->t('Set up a sync password above if you haven\'t already')); ?></li>
                        <li><?php p($l->t('In KOReader: go to Tools → More tools → Progress sync')); ?></li>
                        <li><?php p($l->t('Enable progress sync and select "Custom server"')); ?></li>
                        <li><?php p($l->t('Enter the sync URL, your Nextcloud username, and the sync password from above')); ?></li>
                    </ol>
                </div>
            </div>
        </div>
        
        <!-- OPDS Settings Section -->
        <div id="opds-section" class="content-section">
            <div class="header-wrapper">
                <h2><?php p($l->t('OPDS Access')); ?></h2>
            </div>
            
            <!-- OPDS Section -->
            <div class="connection-section">
                <h3><?php p($l->t('OPDS Catalog Access')); ?></h3>
                <p><?php p($l->t('Access your book library from any OPDS-compatible app using your Nextcloud credentials.')); ?></p>
                
                <div class="setting-row">
                    <label><?php p($l->t('OPDS URL:')); ?></label>
                    <div class="url-display">
                        <input type="text" readonly value="<?php p($_['connection_info']['opds_url']); ?>" class="selectable-input">
                        <button data-copy-text="<?php p($_['connection_info']['opds_url']); ?>" class="copy-btn">
                            <span class="icon icon-clippy"></span>
                        </button>
                    </div>
                </div>
                
                <div class="setting-row">
                    <label><?php p($l->t('Username:')); ?></label>
                    <div class="url-display">
                        <input type="text" readonly value="<?php p($_['user_id']); ?>" class="selectable-input">
                        <button data-copy-text="<?php p($_['user_id']); ?>" class="copy-btn">
                            <span class="icon icon-clippy"></span>
                        </button>
                    </div>
                    <small class="form-help"><?php p($l->t('Use your Nextcloud username')); ?></small>
                </div>
                
                <div class="setting-row">
                    <label><?php p($l->t('Password:')); ?></label>
                    <div class="info-display">
                        <span class="info-text"><?php p($l->t('Use your Nextcloud password or an App Password')); ?></span>
                    </div>
                    <small class="form-help"><?php p($l->t('Same password you use to log into Nextcloud or an Application Password.')); ?></small>
                </div>
            </div>
            
            <!-- Setup Instructions for OPDS -->
            <div class="connection-section">
                <h3><?php p($l->t('Setup Instructions')); ?></h3>
                <div class="setup-instructions">
                    <h4><?php p($l->t('For OPDS-compatible readers:')); ?></h4>
                    <ol>
                        <li><?php p($l->t('Add a new OPDS catalog in your reading app')); ?></li>
                        <li><?php p($l->t('Use the OPDS URL from above')); ?></li>
                        <li><?php p($l->t('Enter your Nextcloud username and (app) password')); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="upload-modal" class="koreader-modal" style="display: none;">
        <div class="koreader-modal-content">
            <div class="koreader-modal-header">
                <h2><?php p($l->t('Upload Books')); ?></h2>
                <button class="koreader-modal-close" id="close-upload-modal">&times;</button>
            </div>
            <div class="koreader-modal-body">
                <div class="ebooks-upload-area">
                    <div class="upload-drop-zone" id="upload-drop-zone">
                        <div class="upload-icon"><span class="icon icon-add" style="font-size: 3em;"></span></div>
                        <h3><?php p($l->t('Upload Books')); ?></h3>
                        <p><?php p($l->t('Drag and drop EPUB, PDF, CBR, or MOBI files here, or click to browse')); ?></p>
                        <input type="file" id="file-input" accept=".epub,.pdf,.cbr,.mobi" multiple style="display: none;">
                        <button class="btn primary" id="choose-files-btn">
                            <?php p($l->t('Choose Files')); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Metadata Edit Modal -->
    <div id="metadata-modal" class="koreader-modal" style="display: none;">
        <div class="koreader-modal-content">
            <div class="koreader-modal-header">
                <h2><?php p($l->t('Edit Book Metadata')); ?></h2>
                <button class="koreader-modal-close" id="close-modal">&times;</button>
            </div>
            
            <div class="koreader-modal-body">
                <form id="metadata-form">
                    <input type="hidden" id="book-id" name="file_path">
                    
                    <!-- Essential Information -->
                    <div class="form-section">
                        <div class="form-group full-width">
                            <label for="book-title"><?php p($l->t('Title')); ?> *</label>
                            <input type="text" id="book-title" name="title" required>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="book-author"><?php p($l->t('Author')); ?></label>
                            <input type="text" id="book-author" name="author">
                        </div>
                    </div>
                    
                    <!-- Publication Details -->
                    <div class="form-section">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="book-date"><?php p($l->t('Year')); ?></label>
                                <input type="number" id="book-date" name="publication_date" min="1000" max="2099" placeholder="YYYY">
                            </div>
                            
                            <div class="form-group">
                                <label for="book-language"><?php p($l->t('Language')); ?></label>
                                <input type="text" id="book-language" name="language" placeholder="en">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="book-publisher"><?php p($l->t('Publisher')); ?></label>
                                <input type="text" id="book-publisher" name="publisher">
                            </div>
                            
                            <div class="form-group">
                                <label for="book-format"><?php p($l->t('Format')); ?></label>
                                <input type="text" id="book-format" name="format" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Comic-specific fields -->
                    <div id="comic-fields" class="comic-metadata-fields" style="display: none;">
                        <div class="form-section">
                            <h3><?php p($l->t('Comic Details')); ?></h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="comic-series"><?php p($l->t('Series')); ?></label>
                                    <input type="text" id="comic-series" name="series">
                                </div>
                                
                                <div class="form-group form-group-small">
                                    <label for="comic-issue"><?php p($l->t('Issue')); ?></label>
                                    <input type="number" id="comic-issue" name="issue">
                                </div>
                                
                                <div class="form-group form-group-small">
                                    <label for="comic-volume"><?php p($l->t('Volume')); ?></label>
                                    <input type="number" id="comic-volume" name="volume">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="koreader-modal-footer">
                <button type="button" class="btn danger" id="delete-metadata"><?php p($l->t('Delete')); ?></button>
                <div class="koreader-modal-footer-right">
                    <button type="button" class="btn secondary" id="cancel-metadata"><?php p($l->t('Cancel')); ?></button>
                    <button type="button" class="btn primary" id="save-metadata"><?php p($l->t('Save & Add to Library')); ?></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Progress Modal -->
    <div id="upload-progress-modal" class="koreader-modal" style="display: none;">
        <div class="koreader-modal-content">
            <div class="koreader-modal-header">
                <h2><?php p($l->t('Uploading Books')); ?></h2>
                <button class="koreader-modal-close" id="close-upload-progress-modal">&times;</button>
            </div>
            <div class="koreader-modal-body">
                <div id="upload-progress-list"></div>
            </div>
        </div>
    </div>
</div>