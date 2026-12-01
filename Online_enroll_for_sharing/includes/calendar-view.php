<?php
$eventsByYear = [];
$calendarEvents = $studentCalendar ? array_filter($CALENDAR, static function ($event) {
    return $event[3] === 'Enrollment';
}) : $CALENDAR;
usort($calendarEvents, function ($first, $second) {
    return strcmp($first[0], $second[0]);
});
foreach ($calendarEvents as $event) {
    $start = strtotime($event[0]);
    // The academic year runs from June through May.
    $firstYear = (int) date('Y', $start);
    if ((int) date('n', $start) < 6) {
        $firstYear--;
    }
    $eventsByYear[$firstYear][date('F Y', $start)][] = $event;
}
krsort($eventsByYear);
$today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d');
$nextEvent = null;
foreach ($calendarEvents as $event) {
    if (($event[1] ?? $event[0]) >= $today) {
        $nextEvent = $event;
        break;
    }
}
?>

<?php if ($studentCalendar) { ?>
  <div class="page-head">
    <div><h1>Enrollment Calendar</h1><p>Course enrollment periods by academic year.</p></div>
    <a class="btn-outline" href="../calendar.php">Full academic calendar</a>
  </div>
<?php } else { ?>
<div class="page-banner">
  <div class="inner">
    <div class="crumbs">Academics</div>
    <h1>Academic Calendar</h1>
    <p>Enrollment periods, exams, holidays and other important dates.</p>
  </div>
</div>
<?php } ?>

<div class="<?php echo $studentCalendar ? 'calendar-content' : 'section calendar-section'; ?>">
  <div class="calendar-timeline">
    <?php if ($nextEvent) {
        [$startDate, $endDate, $title] = $nextEvent;
        $start = new DateTimeImmutable($startDate);
    ?>
      <section class="calendar-feature" aria-labelledby="calendar-next">
        <time class="calendar-feature-date" datetime="<?php echo e($startDate); ?>">
          <span><?php echo e($start->format('M')); ?></span>
          <strong><?php echo e($start->format('j')); ?></strong>
        </time>
        <div>
          <p class="calendar-feature-label"><?php echo $startDate <= $today ? 'Happening now' : ($studentCalendar ? 'Next enrollment period' : 'Next on the calendar'); ?></p>
          <h2 id="calendar-next"><?php echo e($title); ?></h2>
          <p><?php echo e(ygu_date_range($startDate, $endDate)); ?></p>
        </div>
        <?php if ($studentCalendar) { ?><a class="btn btn-gold" href="enroll.php">View course enrollment</a><?php } ?>
      </section>
    <?php } elseif ($studentCalendar) { ?>
      <p class="alert alert-info">There are no upcoming enrollment periods on the calendar.</p>
    <?php } elseif (!$eventsByYear) { ?>
      <p class="empty">No academic dates have been posted.</p>
    <?php } ?>

    <?php if (count($eventsByYear) > 1) { ?>
      <nav class="calendar-years" aria-label="Jump to academic year">
        <?php foreach (array_keys($eventsByYear) as $year) { ?>
          <a href="#academic-year-<?php echo $year; ?>">A.Y. <?php echo $year; ?>&ndash;<?php echo $year + 1; ?></a>
        <?php } ?>
      </nav>
    <?php } ?>

    <?php foreach ($eventsByYear as $firstYear => $months) { ?>
      <section class="calendar-year" id="academic-year-<?php echo $firstYear; ?>">
      <h2>A.Y. <?php echo $firstYear; ?>&ndash;<?php echo $firstYear + 1; ?></h2>
      <?php foreach ($months as $month => $events) { ?>
        <div class="calendar-month">
          <h3><?php echo e($month); ?></h3>
          <ul class="calendar-list">
            <?php foreach ($events as $ev) {
                $end = $ev[1] ? $ev[1] : $ev[0];
                $status = $end < $today ? 'Ended' : ($ev[0] > $today ? 'Upcoming' : 'In progress');
            ?>
              <li>
                <time datetime="<?php echo e($ev[0]); ?>"><?php echo e(ygu_date_range($ev[0], $ev[1])); ?></time>
                <span class="calendar-event-title"><?php echo e($ev[2]); ?></span>
                <?php if ($studentCalendar) { ?>
                  <span class="calendar-event-status"><?php echo e($status); ?></span>
                <?php } else { ?>
                  <span class="tag tag-<?php echo e($ev[3]); ?>"><?php echo e($ev[3]); ?></span>
                <?php } ?>
              </li>
            <?php } ?>
          </ul>
        </div>
      <?php } ?>
      </section>
    <?php } ?>
  </div>
</div>

