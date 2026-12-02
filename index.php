<?php
$pageTitle = 'Halit Momunjan';

// Change this to your real email address
$email = 'your@email.com';
$github = 'Elpatron072';

$projects = [
    [
        'title' => 'Gradnet',
        'year'  => '2025',
        'text'  => 'An alumni platform built with Development Team \'25. I worked on the group chat and direct messaging system, plus the about and home pages.',
        'tags'  => 'php · mysql · pdo · css',
    ],
    [
        'title' => 'Last Breaths',
        'year'  => '2026',
        'text'  => 'A Roblox game by Zero Line Studios. Maps like Kolvuta, Eskikoy and Cinder Island, each with its own risk level. I build the props myself in Blender.',
        'tags'  => 'roblox studio · luau · blender',
    ],
    [
        'title' => 'Rijschool Fam',
        'year'  => '2026',
        'text'  => 'A website for a driving school, built as a school project.',
        'tags'  => 'php · html · css',
    ],
];

$nowItems = [
    'Building the main menu and deploy system for Last Breaths',
    'Modelling new props in Blender',
    'Working on the chat system for Gradnet with my team',
];

$experiences = [
    [
        'period' => '2026 — now',
        'role'   => 'Game developer',
        'place'  => 'Zero Line Studios',
        'text'   => 'Making Last Breaths in Roblox Studio: maps, gameplay systems and 3D props.',
    ],
    [
        'period' => '2025',
        'role'   => 'Web developer',
        'place'  => 'Development Team \'25',
        'text'   => 'Built the chat and messaging system for Gradnet, an alumni platform.',
    ],
    [
        'period' => 'school',
        'role'   => 'Student',
        'place'  => 'Software development',
        'text'   => 'Learning web development through projects: PHP, databases, HTML and CSS.',
    ],
];

$tools = ['PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript', 'Luau', 'Roblox Studio', 'Blender', 'XAMPP', 'Git'];

include 'includes/header.php';
?>

<div class="intro">
    <h1>Halit<br><em>Momunjan</em></h1>
    <p>Student developer. I build websites with PHP and games in Roblox, and I like knowing how things work under the hood.</p>
</div>

<section id="now">
    <span class="label">now</span>
    <ul class="now-list">
        <?php foreach ($nowItems as $item): ?>
            <li><?= htmlspecialchars($item) ?></li>
        <?php endforeach; ?>
    </ul>
    <p class="updated">last updated <?= date('F Y') ?></p>
</section>

<section id="about">
    <span class="label">about</span>
    <p>I'm a student who learns best by building. Most of my time goes into web projects with my team and a game I'm making on the side.</p>
    <p>I like simple code that does one thing well, and I'd rather understand a tool than just use it.</p>
</section>

<section id="work">
    <span class="label">work</span>
    <ul class="work-list">
        <?php foreach ($projects as $project): ?>
            <li class="work-item">
                <h3><?= htmlspecialchars($project['title']) ?></h3>
                <span class="year"><?= htmlspecialchars($project['year']) ?></span>
                <p><?= htmlspecialchars($project['text']) ?></p>
                <span class="tags"><?= htmlspecialchars($project['tags']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section id="experience">
    <span class="label">experience</span>
    <ol class="timeline">
        <?php foreach ($experiences as $experience): ?>
            <li class="timeline-item">
                <span class="period"><?= htmlspecialchars($experience['period']) ?></span>
                <div>
                    <h3><?= htmlspecialchars($experience['role']) ?> <span class="place">@ <?= htmlspecialchars($experience['place']) ?></span></h3>
                    <p><?= htmlspecialchars($experience['text']) ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<section id="tools">
    <span class="label">tools</span>
    <ul class="tool-list">
        <?php foreach ($tools as $tool): ?>
            <li><?= htmlspecialchars($tool) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section id="contact">
    <span class="label">contact</span>
    <p class="contact-text">Want to work together or just talk code? Reach out.</p>
    <ul class="contact-list">
        <li><a class="contact-link" href="mailto:<?= htmlspecialchars($email) ?>">say hi &rarr;</a></li>
        <li><a class="contact-link" href="https://github.com/<?= htmlspecialchars($github) ?>" target="_blank" rel="noopener">github &rarr;</a></li>
    </ul>
</section>

<?php include 'includes/footer.php'; ?>
