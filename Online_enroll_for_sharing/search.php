<?php
session_start();
$role = 'public';
$pageTitle = 'Search';
$wide = true;
$searchQuery = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$searchQuery = substr($searchQuery, 0, 120);
include __DIR__ . '/includes/header.php';

$pages = [
    ['About YGU', 'about.php', 'University history, mission, vision and core values.'],
    ['Campus and Facilities', 'about.php#facilities', 'Library, study commons, classrooms, computer labs and student life.'],
    ['Degree Programs', 'programs.php', 'Bachelor of Science in Information Technology (BSIT) and Computer Science (BSCS).'],
    ['Academic Calendar', 'calendar.php', 'Academic year dates, enrollment periods, classes, exams and holidays.'],
    ['Admissions', 'admissions.php', 'Application requirements, school fees and online enrollment steps.'],
    ['Apply Online', 'apply.php', 'Submit an admission application and upload your report card, good moral certificate, PSA birth certificate and other documents.'],
    ['Contact', 'contact.php', 'University address, registrar email, phone number and office hours.'],
    ['Campus News', 'news.php', 'University updates and campus highlights.'],
];
foreach ($EXAMPLE_DEGREE_PROGRAMS as [$id, $title, $description, $topics]) {
    $pages[] = [$title . ' (program example)', 'programs.php#' . $id, $description, implode(' ', $topics)];
}
foreach ($CAMPUS_NEWS as $story) {
    $pages[] = [$story['title'], 'news.php#' . $story['id'], $story['summary'], $story['details']];
}

$matches = [];
if ($searchQuery !== '') {
    $terms = preg_split('/\s+/', $searchQuery);
    foreach ($pages as $page) {
        $content = implode(' ', $page);
        foreach ($terms as $term) {
            if (stripos($content, $term) === false) {
                continue 2;
            }
        }
        $matches[] = $page;
    }
}
?>

<div class="page-banner">
  <div class="inner"><h1>Search the website</h1></div>
</div>

<section class="section">
  <div class="inner">
    <?php if ($searchQuery === '') { ?>
      <p>Enter a term in the search box above.</p>
    <?php } elseif (!$matches) { ?>
      <p>No results found for &ldquo;<?php echo e($searchQuery); ?>&rdquo;.</p>
    <?php } else { ?>
      <h2 class="section-title">Results for &ldquo;<?php echo e($searchQuery); ?>&rdquo;</h2>
      <?php foreach ($matches as [$title, $href, $description]) { ?>
        <article class="card">
          <h2><a href="<?php echo e($href); ?>"><?php echo e($title); ?></a></h2>
          <p><?php echo e($description); ?></p>
        </article>
      <?php } ?>
    <?php } ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
