<?php
function app_db(): mysqli
{
    static $connection;

    if (!$connection) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $connection = new mysqli(
            getenv('SAMSPACE_DB_HOST') ?: 'localhost',
            getenv('SAMSPACE_DB_USER') ?: 'root',
            getenv('SAMSPACE_DB_PASSWORD') ?: '',
            getenv('SAMSPACE_DB_NAME') ?: 'devwithsam'
        );
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}

function initialize_content_store(): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $db = app_db();
    $schema = [
        'CREATE TABLE IF NOT EXISTS portfolio_experience (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            company VARCHAR(180) NOT NULL,
            employment_type VARCHAR(120) NOT NULL,
            period VARCHAR(120) NOT NULL,
            description TEXT NOT NULL,
            sort_order INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4',
        'CREATE TABLE IF NOT EXISTS portfolio_projects (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            category VARCHAR(60) NOT NULL,
            category_label VARCHAR(80) NOT NULL,
            description TEXT NOT NULL,
            technologies TEXT NOT NULL,
            image_url VARCHAR(500) NOT NULL DEFAULT \'\',
            link_url VARCHAR(500) NOT NULL DEFAULT \'\',
            link_label VARCHAR(100) NOT NULL DEFAULT \'\',
            sort_order INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4',
        'CREATE TABLE IF NOT EXISTS portfolio_skills (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            subtitle VARCHAR(180) NOT NULL,
            items TEXT NOT NULL,
            sort_order INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4',
        'CREATE TABLE IF NOT EXISTS portfolio_education (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            level VARCHAR(180) NOT NULL,
            score VARCHAR(180) NOT NULL,
            institution VARCHAR(220) NOT NULL,
            description TEXT NOT NULL,
            detail_left VARCHAR(180) NOT NULL,
            detail_right VARCHAR(180) NOT NULL,
            sort_order INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4',
        'CREATE TABLE IF NOT EXISTS cms_settings (
            setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    ];

    foreach ($schema as $statement) {
        $db->query($statement);
    }

    $seedCheck = $db->prepare('SELECT setting_value FROM cms_settings WHERE setting_key = ?');
    $seedKey = 'portfolio_content_seeded';
    $seedCheck->bind_param('s', $seedKey);
    $seedCheck->execute();
    $seedCheck->store_result();
    $alreadySeeded = $seedCheck->num_rows > 0;
    $seedCheck->close();

    if (!$alreadySeeded) {
        seed_content_table($db, 'portfolio_experience', ['title', 'company', 'employment_type', 'period', 'description', 'sort_order'], [
            ['Freelancer', 'Lapiz Digital Services', 'Freelancer', 'Current · Active Engagement', 'Continuing collaboration with Lapiz Digital Services as an independent freelancer, architecting full-stack web features, optimizing backend workflows, and delivering production solutions.', 0],
            ['Full Stack Developer', 'Lapiz Digital Services', 'Onsite Internship', 'Second Internship', 'Completed an onsite full-stack development internship focused on end-to-end web application engineering, database integration, responsive UI design, and production deployment workflows.', 1],
            ['Full Stack Web Developer', 'Victory Visions Software Development Company', 'Onsite Internship', 'First Internship', 'Built and maintained full-stack web solutions onsite, translating client requirements into clean frontend interfaces and reliable PHP/MySQL and JavaScript backend logic.', 2]
        ]);

        seed_content_table($db, 'portfolio_projects', ['title', 'category', 'category_label', 'description', 'technologies', 'image_url', 'link_url', 'link_label', 'sort_order'], [
            ['AI Chatbot Assistant', 'ai-apps', 'AI & Apps', 'Conversational AI assistant engineered for intelligent, context-aware, and responsive user interactions across everyday queries and productivity tasks.', 'Python, NLP / AI', '', 'https://github.com/SamJoel2007', 'GitHub', 0],
            ['AI Code Generating Bot using LLM (Ollama)', 'ai-apps', 'AI & Apps', 'Local LLM-powered code generation tool running on Ollama for fast, offline-capable, and privacy-first developer coding workflows.', 'Ollama, Local LLM, Python', '', 'https://github.com/SamJoel2007', 'GitHub', 1],
            ['Revelation', 'game-dev', 'Game Dev', 'Original Roblox horror game featuring atmospheric suspense, custom gameplay scripting, dynamic lighting, and immersive interactive environments.', 'Roblox Studio, Lua, Horror', '', '', 'Roblox', 2],
            ['DevWithSam', 'web', 'Web', 'Personal engineering and cybersecurity portfolio built with clean responsive architecture, category filtering, and PHP backend contact handling.', 'HTML/CSS/JS, PHP', '', '#about', 'Live', 3],
            ['Wallibear', 'web', 'Web', 'Free wallpaper web platform offering curated high-resolution wallpapers with clean visual browsing, fast search, and instant downloads.', 'HTML/CSS/JS, PHP/MySQL', '', 'https://github.com/SamJoel2007', 'GitHub', 4],
            ['AceBeats', 'ai-apps', 'AI & Apps', 'Android application designed for streaming and listening to focus-enhancing binaural beats for deep study, relaxation, and productivity.', 'Android, Java / .NET MAUI', '', 'https://github.com/SamJoel2007', 'GitHub', 5]
        ]);

        seed_content_table($db, 'portfolio_skills', ['title', 'subtitle', 'items', 'sort_order'], [
            ['Web & Backend', 'A / Frontend & Relational Data', "HTML\nCSS\nJavaScript (JS)\nPHP\nMySQL", 0],
            ['Programming & .NET', 'B / Cross-Platform & Desktop', "Python\nJava\nC# .NET Basics\n.NET MAUI\n.NET WinForms Applications", 1],
            ['Cybersecurity & OSINT', 'C / Recon, Packet Analysis & Linux', "Linux\nNmap\nWireshark\nMetasploit\nhping3\nOSINT Tools", 2]
        ]);

        seed_content_table($db, 'portfolio_education', ['level', 'score', 'institution', 'description', 'detail_left', 'detail_right', 'sort_order'], [
            ['Undergraduate', 'CGPA: 8.3 / 10', 'SRM Easwari Engineering College', 'B.E. Computer Science and Engineering — Second Year Student', 'Chennai, Tamil Nadu', 'In Progress', 0],
            ['Secondary & Higher Secondary', '12th: 80% / 10th: 81%', 'Montfort Matriculation Higher Secondary School', 'Higher Secondary & Secondary School Education', 'STEM & Computer Science Track', 'Completed', 1]
        ]);

        $markSeeded = $db->prepare('INSERT INTO cms_settings (setting_key, setting_value) VALUES (?, ?)');
        $seedValue = '1';
        $markSeeded->bind_param('ss', $seedKey, $seedValue);
        $markSeeded->execute();
        $markSeeded->close();
    }

    $initialized = true;
}

function seed_content_table(mysqli $db, string $table, array $columns, array $rows): void
{
    $quotedColumns = implode(', ', array_map(static fn(string $column): string => '`' . $column . '`', $columns));
    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
    $types = implode('', array_map(static fn($value): string => is_int($value) ? 'i' : 's', $rows[0]));
    $statement = $db->prepare("INSERT INTO `$table` ($quotedColumns) VALUES ($placeholders)");

    foreach ($rows as $row) {
        $values = $row;
        $statement->bind_param($types, ...$values);
        $statement->execute();
    }

    $statement->close();
}

function content_rows(string $table): array
{
    $allowedTables = [
        'experience' => 'portfolio_experience',
        'projects' => 'portfolio_projects',
        'skills' => 'portfolio_skills',
        'education' => 'portfolio_education'
    ];

    if (!isset($allowedTables[$table])) {
        throw new InvalidArgumentException('Unknown content section.');
    }

    initialize_content_store();
    return app_db()->query('SELECT * FROM `' . $allowedTables[$table] . '` ORDER BY sort_order, id')->fetch_all(MYSQLI_ASSOC);
}

function content_escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function content_safe_url(string $url): string
{
    $url = trim($url);
    $scheme = parse_url($url, PHP_URL_SCHEME);

    if (str_starts_with($url, '//') || ($scheme !== null && !in_array(strtolower($scheme), ['http', 'https', 'mailto'], true))) {
        return '';
    }

    return $url;
}