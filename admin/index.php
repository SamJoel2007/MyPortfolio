<?php
require_once __DIR__ . '/../content_store.php';

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);
session_start();
initialize_content_store();

const ADMIN_EMAIL = 'samgladson07@gmail.com';
const ADMIN_PASSWORD_HASH = '$2y$12$WN7b87zkhjpL6ZvRT0m4w.eekNadl9M0eSFLN./OGSzQqrjnisiYa';

function admin_specs(): array
{
    return [
        'experience' => [
            'title' => 'Work Experience', 'table' => 'portfolio_experience', 'name' => 'title',
            'fields' => [
                ['name' => 'title', 'label' => 'Role title', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'company', 'label' => 'Company', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'employment_type', 'label' => 'Employment type', 'type' => 'text', 'required' => true, 'max' => 120],
                ['name' => 'period', 'label' => 'Period / status', 'type' => 'text', 'required' => true, 'max' => 120],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'required' => true, 'max' => 5000],
                ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'required' => false, 'max' => 6]
            ]
        ],
        'projects' => [
            'title' => 'Projects', 'table' => 'portfolio_projects', 'name' => 'title',
            'fields' => [
                ['name' => 'title', 'label' => 'Project name', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'category', 'label' => 'Category key (lowercase, use hyphens)', 'type' => 'text', 'required' => true, 'max' => 60],
                ['name' => 'category_label', 'label' => 'Category label', 'type' => 'text', 'required' => true, 'max' => 80],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'required' => true, 'max' => 5000],
                ['name' => 'technologies', 'label' => 'Technologies (comma-separated)', 'type' => 'textarea', 'required' => true, 'max' => 1000],
                ['name' => 'image_url', 'label' => 'Image path or URL (optional)', 'type' => 'text', 'required' => false, 'max' => 500],
                ['name' => 'link_url', 'label' => 'Project link (optional)', 'type' => 'text', 'required' => false, 'max' => 500],
                ['name' => 'link_label', 'label' => 'Link label', 'type' => 'text', 'required' => false, 'max' => 100],
                ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'required' => false, 'max' => 100]
            ]
        ],
        'skills' => [
            'title' => 'Technical Skills', 'table' => 'portfolio_skills', 'name' => 'title',
            'fields' => [
                ['name' => 'title', 'label' => 'Skill group title', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'subtitle', 'label' => 'Group subtitle', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'items', 'label' => 'Skills (one per line)', 'type' => 'textarea', 'required' => true, 'max' => 3000],
                ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'required' => false, 'max' => 20]
            ]
        ],
        'education' => [
            'title' => 'Education', 'table' => 'portfolio_education', 'name' => 'institution',
            'fields' => [
                ['name' => 'level', 'label' => 'Credential / level', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'score', 'label' => 'Score / badge', 'type' => 'text', 'required' => false, 'max' => 180],
                ['name' => 'institution', 'label' => 'Institution', 'type' => 'text', 'required' => true, 'max' => 220],
                ['name' => 'description', 'label' => 'Program / description', 'type' => 'textarea', 'required' => true, 'max' => 3000],
                ['name' => 'detail_left', 'label' => 'Footer detail (left)', 'type' => 'text', 'required' => false, 'max' => 180],
                ['name' => 'detail_right', 'label' => 'Footer detail (right)', 'type' => 'text', 'required' => false, 'max' => 180],
                ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'required' => false, 'max' => 20]
            ]
        ]
    ];
}

function admin_redirect(string $section, string $notice): void
{
    header('Location: index.php?section=' . rawurlencode($section) . '&notice=' . rawurlencode($notice));
    exit;
}

function admin_bind_values(mysqli_stmt $statement, string $types, array &$values): void
{
    $bindings = [$types];
    foreach ($values as $index => &$value) {
        $bindings[] = &$value;
    }
    call_user_func_array([$statement, 'bind_param'], $bindings);
}

function admin_csrf_valid(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$specs = admin_specs();
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        http_response_code(400);
        $errorMessage = 'Your session token expired. Refresh the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'login') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');

            if (hash_equals(ADMIN_EMAIL, $email) && password_verify($password, ADMIN_PASSWORD_HASH)) {
                session_regenerate_id(true);
                $_SESSION['admin_authenticated'] = true;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: index.php');
                exit;
            }

            $errorMessage = 'The email or password is incorrect.';
        } elseif ($action === 'logout' && !empty($_SESSION['admin_authenticated'])) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php');
            exit;
        } elseif (empty($_SESSION['admin_authenticated'])) {
            http_response_code(401);
            $errorMessage = 'Please sign in to continue.';
        } else {
            $section = is_string($_POST['section'] ?? null) ? $_POST['section'] : '';
            $itemId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

            if (!isset($specs[$section])) {
                http_response_code(400);
                $errorMessage = 'Unknown content section.';
            } else {
                $spec = $specs[$section];

                try {
                    if ($action === 'delete' && $itemId && $itemId > 0) {
                        $statement = app_db()->prepare('DELETE FROM `' . $spec['table'] . '` WHERE id = ?');
                        $statement->bind_param('i', $itemId);
                        $statement->execute();
                        $statement->close();
                        admin_redirect($section, 'deleted');
                    }

                    if ($action === 'save') {
                        $values = [];
                        $types = '';
                        $validationError = '';

                        foreach ($spec['fields'] as $field) {
                            $fieldName = $field['name'];
                            $rawValue = $_POST[$fieldName] ?? '';
                            $value = is_string($rawValue) ? trim($rawValue) : '';

                            if ($field['type'] === 'number') {
                                $value = $value === '' ? 0 : filter_var($value, FILTER_VALIDATE_INT);
                                if ($value === false || $value < 0 || $value > 10000) {
                                    $validationError = 'Display order must be a non-negative whole number.';
                                    break;
                                }
                                $types .= 'i';
                            } else {
                                if (!empty($field['required']) && $value === '') {
                                    $validationError = $field['label'] . ' is required.';
                                    break;
                                }
                                if (strlen($value) > $field['max']) {
                                    $validationError = $field['label'] . ' is too long.';
                                    break;
                                }
                                $types .= 's';
                            }

                            if ($fieldName === 'category' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value)) {
                                $validationError = 'Category key must use lowercase letters, numbers, and hyphens.';
                                break;
                            }

                            if (in_array($fieldName, ['image_url', 'link_url'], true) && content_safe_url($value) !== $value) {
                                $validationError = 'Use a relative path, anchor, or http(s) URL for links and images.';
                                break;
                            }

                            $values[] = $value;
                        }

                        if ($validationError !== '') {
                            $errorMessage = $validationError;
                        } else {
                            $columns = array_column($spec['fields'], 'name');
                            if ($itemId && $itemId > 0) {
                                $assignments = implode(', ', array_map(static fn(string $column): string => '`' . $column . '` = ?', $columns));
                                $statement = app_db()->prepare('UPDATE `' . $spec['table'] . '` SET ' . $assignments . ' WHERE id = ?');
                                $values[] = $itemId;
                                $types .= 'i';
                            } else {
                                $quotedColumns = implode(', ', array_map(static fn(string $column): string => '`' . $column . '`', $columns));
                                $placeholders = implode(', ', array_fill(0, count($columns), '?'));
                                $statement = app_db()->prepare('INSERT INTO `' . $spec['table'] . '` (' . $quotedColumns . ') VALUES (' . $placeholders . ')');
                            }

                            admin_bind_values($statement, $types, $values);
                            $statement->execute();
                            $statement->close();
                            admin_redirect($section, 'saved');
                        }
                    }
                } catch (mysqli_sql_exception $exception) {
                    $errorMessage = 'The change could not be saved. Check the form and try again.';
                }
            }
        }
    }
}

$isAuthenticated = !empty($_SESSION['admin_authenticated']);
$section = is_string($_GET['section'] ?? null) ? $_GET['section'] : 'experience';
if ($section !== 'contacts' && !isset($specs[$section])) {
    $section = 'experience';
}
$csrfToken = content_escape($_SESSION['csrf_token']);
$notice = is_string($_GET['notice'] ?? null) ? $_GET['notice'] : '';
$editingRecord = null;
$records = [];
$contacts = [];

if ($isAuthenticated) {
    if ($section === 'contacts') {
        $contacts = app_db()->query('SELECT id, name, topic, message FROM contact ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
    } else {
        $records = content_rows($section);
        $editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
        if ($editId && $editId > 0) {
            $table = $specs[$section]['table'];
            $statement = app_db()->prepare('SELECT * FROM `' . $table . '` WHERE id = ?');
            $statement->bind_param('i', $editId);
            $statement->execute();
            $editingRecord = $statement->get_result()->fetch_assoc() ?: null;
            $statement->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DevWithSam</title>
    <style>
        :root { color-scheme: light; --ink: #17191c; --slate: #5b626b; --muted: #78818b; --line: #dce1e5; --paper: #f5f7f8; --white: #fff; --accent: #c4ee53; --danger: #b42318; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font: 15px/1.5 "Plus Jakarta Sans", "Segoe UI", sans-serif; }
        button, input, textarea { font: inherit; }
        a { color: inherit; }
        .shell { max-width: 1180px; margin: 0 auto; padding: 28px 22px 56px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 18px; border-bottom: 1px solid var(--line); padding-bottom: 20px; }
        .brand { display: flex; align-items: center; gap: 12px; font-size: 15px; font-weight: 750; }
        .brand-mark { width: 36px; height: 36px; display: grid; place-items: center; background: var(--ink); color: var(--accent); border-radius: 8px; font-weight: 800; }
        .top-actions { display: flex; align-items: center; gap: 18px; color: var(--slate); font-size: 13px; }
        .top-actions a { text-decoration: none; }
        .top-actions a:hover { color: var(--ink); }
        .logout { border: 0; background: none; padding: 8px 0; cursor: pointer; color: var(--slate); }
        .intro { padding: 30px 0 20px; }
        .eyebrow { color: var(--muted); font: 11px/1.4 "JetBrains Mono", Consolas, monospace; text-transform: uppercase; letter-spacing: .08em; }
        h1 { font-size: clamp(26px, 4vw, 36px); letter-spacing: 0; line-height: 1.15; margin: 8px 0 5px; }
        .intro p { color: var(--slate); margin: 0; }
        .tabs { display: flex; overflow-x: auto; gap: 6px; border-bottom: 1px solid var(--line); margin-bottom: 22px; }
        .tabs a { flex: 0 0 auto; text-decoration: none; color: var(--slate); padding: 11px 14px; border-bottom: 2px solid transparent; font-size: 13px; }
        .tabs a.active { color: var(--ink); border-bottom-color: var(--ink); font-weight: 700; }
        .layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(300px, .82fr); gap: 20px; align-items: start; }
        .panel { background: var(--white); border: 1px solid var(--line); border-radius: 8px; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 17px 18px; border-bottom: 1px solid var(--line); }
        h2 { margin: 0; font-size: 16px; }
        .panel-body { padding: 18px; }
        .record-list { display: grid; gap: 10px; }
        .record { border: 1px solid var(--line); border-radius: 7px; padding: 13px; }
        .record-title { font-weight: 700; overflow-wrap: anywhere; }
        .record-meta { color: var(--muted); font-size: 12px; margin-top: 3px; }
        .record-actions { display: flex; align-items: center; gap: 14px; margin-top: 11px; }
        .record-actions a { color: var(--slate); font-size: 12px; text-decoration: none; }
        .record-actions a:hover { color: var(--ink); text-decoration: underline; }
        .record-actions button { padding: 0; border: 0; background: none; color: var(--danger); cursor: pointer; font-size: 12px; }
        .form-grid { display: grid; gap: 13px; }
        label { display: block; font-size: 12px; font-weight: 650; color: var(--slate); margin-bottom: 5px; }
        input, textarea { display: block; width: 100%; padding: 10px 11px; color: var(--ink); background: var(--white); border: 1px solid #cbd1d7; border-radius: 6px; outline: none; }
        input:focus, textarea:focus { border-color: #29323b; box-shadow: 0 0 0 2px rgba(41,50,59,.1); }
        textarea { min-height: 92px; resize: vertical; }
        .button { display: inline-flex; align-items: center; justify-content: center; min-height: 40px; padding: 9px 14px; border: 1px solid var(--ink); border-radius: 6px; background: var(--ink); color: white; text-decoration: none; font-size: 13px; font-weight: 650; cursor: pointer; }
        .button:hover { background: #30343a; }
        .button.secondary { color: var(--ink); background: white; border-color: var(--line); }
        .button.secondary:hover { border-color: var(--ink); }
        .form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; margin-top: 4px; }
        .notice { margin: 0 0 18px; padding: 11px 13px; border: 1px solid #c9dfa0; border-radius: 6px; background: #f4f9e9; color: #35510c; font-size: 13px; }
        .notice.error { border-color: #f2c5c2; background: #fff5f4; color: var(--danger); }
        .empty { color: var(--muted); font-size: 13px; padding: 10px 0; }
        .inbox { display: grid; gap: 12px; }
        .message { border: 1px solid var(--line); border-radius: 7px; padding: 15px; }
        .message-head { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; margin-bottom: 7px; }
        .message-topic { color: var(--muted); font-size: 12px; }
        .message p { white-space: pre-wrap; overflow-wrap: anywhere; margin: 8px 0 0; color: var(--slate); }
        .login-wrap { min-height: 100vh; display: grid; place-items: center; padding: 22px; background: radial-gradient(circle at 82% 10%, #e8f0d7 0, transparent 30%), var(--paper); }
        .login-card { width: min(100%, 410px); padding: 30px; background: white; border: 1px solid var(--line); border-radius: 9px; box-shadow: 0 18px 50px rgba(23,25,28,.08); }
        .login-card .brand { margin-bottom: 30px; }
        .login-card h1 { margin-bottom: 6px; }
        .login-card > p { margin: 0 0 23px; color: var(--slate); font-size: 13px; }
        @media (max-width: 760px) { .shell { padding: 18px 14px 40px; } .layout { grid-template-columns: 1fr; } .top-actions .user-email { display: none; } }
    </style>
</head>
<body>
<?php if (!$isAuthenticated): ?>
    <main class="login-wrap">
        <section class="login-card" aria-labelledby="login-title">
            <div class="brand"><span class="brand-mark">S</span><span>DevWithSam <span class="eyebrow">/ Admin</span></span></div>
            <h1 id="login-title">Sign in</h1>
            <p>Manage portfolio content and incoming messages.</p>
            <?php if ($errorMessage !== ''): ?><div class="notice error" role="alert"><?= content_escape($errorMessage) ?></div><?php endif; ?>
            <form method="post" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <input type="hidden" name="action" value="login">
                <div><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required></div>
                <div><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
                <button class="button" type="submit">Sign in</button>
            </form>
        </section>
    </main>
<?php else: ?>
    <main class="shell">
        <header class="topbar">
            <div class="brand"><span class="brand-mark">S</span><span>DevWithSam <span class="eyebrow">/ Admin</span></span></div>
            <div class="top-actions">
                <span class="user-email"><?= content_escape(ADMIN_EMAIL) ?></span>
                <a href="../index.php">View site</a>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                    <input type="hidden" name="action" value="logout">
                    <button class="logout" type="submit">Sign out</button>
                </form>
            </div>
        </header>
        <section class="intro">
            <div class="eyebrow">Portfolio management</div>
            <h1>Dashboard</h1>
            <p>Update the sections shown on your public portfolio.</p>
        </section>
        <nav class="tabs" aria-label="Dashboard sections">
            <?php foreach ($specs as $key => $spec): ?>
                <a class="<?= $section === $key ? 'active' : '' ?>" href="?section=<?= content_escape($key) ?>"><?= content_escape($spec['title']) ?></a>
            <?php endforeach; ?>
            <a class="<?= $section === 'contacts' ? 'active' : '' ?>" href="?section=contacts">Contact submissions</a>
        </nav>
        <?php if ($notice !== ''): ?><div class="notice"><?= $notice === 'deleted' ? 'Item deleted.' : 'Changes saved.' ?></div><?php endif; ?>
        <?php if ($errorMessage !== ''): ?><div class="notice error" role="alert"><?= content_escape($errorMessage) ?></div><?php endif; ?>

        <?php if ($section === 'contacts'): ?>
            <section class="panel">
                <div class="panel-head"><h2>Contact submissions</h2><span class="eyebrow"><?= count($contacts) ?> messages</span></div>
                <div class="panel-body">
                    <?php if (!$contacts): ?><p class="empty">No contact messages yet.</p><?php else: ?>
                        <div class="inbox">
                            <?php $topicLabels = [1 => 'Full Stack Web Project', 2 => 'Freelance Inquiry', 3 => 'AI / LLM Tool Collaboration', 4 => 'Cybersecurity / OSINT', 5 => 'Roblox Game Dev']; ?>
                            <?php foreach ($contacts as $contact): ?>
                                <article class="message">
                                    <div class="message-head"><strong><?= content_escape($contact['name']) ?></strong><span class="message-topic"><?= content_escape($topicLabels[(int) $contact['topic']] ?? 'Other') ?> · #<?= (int) $contact['id'] ?></span></div>
                                    <p><?= content_escape($contact['message']) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php else: ?>
            <?php
            $spec = $specs[$section];
            $recordName = $spec['name'];
            $formRecord = $editingRecord ?? [];
            ?>
            <div class="layout">
                <section class="panel">
                    <div class="panel-head"><h2><?= content_escape($spec['title']) ?></h2><span class="eyebrow"><?= count($records) ?> items</span></div>
                    <div class="panel-body">
                        <?php if (!$records): ?><p class="empty">No items yet. Add one using the form.</p><?php else: ?>
                            <div class="record-list">
                                <?php foreach ($records as $record): ?>
                                    <?php
                                    $title = $record[$recordName] ?? 'Untitled';
                                    $meta = $section === 'experience' ? $record['company'] . ' · ' . $record['period'] : ($section === 'projects' ? $record['category_label'] : ($section === 'skills' ? $record['subtitle'] : $record['level']));
                                    ?>
                                    <article class="record">
                                        <div class="record-title"><?= content_escape($title) ?></div>
                                        <div class="record-meta"><?= content_escape($meta) ?></div>
                                        <div class="record-actions">
                                            <a href="?section=<?= content_escape($section) ?>&amp;edit=<?= (int) $record['id'] ?>">Edit</a>
                                            <form method="post" onsubmit="return confirm('Delete this item?')">
                                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="section" value="<?= content_escape($section) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $record['id'] ?>">
                                                <button type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
                <section class="panel">
                    <div class="panel-head"><h2><?= $editingRecord ? 'Edit item' : 'Add item' ?></h2></div>
                    <div class="panel-body">
                        <form method="post" class="form-grid">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            <input type="hidden" name="action" value="save">
                            <input type="hidden" name="section" value="<?= content_escape($section) ?>">
                            <input type="hidden" name="id" value="<?= (int) ($editingRecord['id'] ?? 0) ?>">
                            <?php foreach ($spec['fields'] as $field): ?>
                                <?php
                                $fieldName = $field['name'];
                                $fieldValue = $formRecord[$fieldName] ?? ($fieldName === 'sort_order' ? count($records) : '');
                                ?>
                                <div>
                                    <label for="field-<?= content_escape($fieldName) ?>"><?= content_escape($field['label']) ?></label>
                                    <?php if ($field['type'] === 'textarea'): ?>
                                        <textarea id="field-<?= content_escape($fieldName) ?>" name="<?= content_escape($fieldName) ?>" maxlength="<?= (int) $field['max'] ?>" <?= !empty($field['required']) ? 'required' : '' ?>><?= content_escape($fieldValue) ?></textarea>
                                    <?php else: ?>
                                        <input id="field-<?= content_escape($fieldName) ?>" name="<?= content_escape($fieldName) ?>" type="<?= content_escape($field['type']) ?>" value="<?= content_escape($fieldValue) ?>" <?= isset($field['max']) && $field['type'] !== 'number' ? 'maxlength="' . (int) $field['max'] . '"' : '' ?> <?= !empty($field['required']) ? 'required' : '' ?>>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <div class="form-actions">
                                <button class="button" type="submit">Save changes</button>
                                <?php if ($editingRecord): ?><a class="button secondary" href="?section=<?= content_escape($section) ?>">Cancel</a><?php endif; ?>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        <?php endif; ?>
    </main>
<?php endif; ?>
</body>
</html>