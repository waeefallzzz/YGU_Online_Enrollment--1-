<?php
// Shared school details and public site content.

$BRAND = [
    'name'        => 'Young Gods University',
    'short'       => 'YGU',
    'motto'       => 'Ascend to Greatness',
    'tagline'     => 'Official Online Enrollment & Student Portal',
    'logo'        => 'assets/logo.svg',
    'favicon'     => 'assets/favicon.svg',

    'school_year' => '2026 - 2027',
    'semester'    => '1st Semester',

    'hero_title'  => 'Ascend to Greatness',
    'hero_text'   => 'Young Gods University is a modern institution devoted to academic excellence, character formation and service. Explore our programs and apply online through the Admissions page.',

    'mission'     => 'To form competent, principled and globally minded graduates through rigorous instruction, meaningful research and a culture of service to the community.',
    'vision'      => 'A leading university recognized for academic excellence, innovation and the character of its graduates: young people who rise to greatness and lift others with them.',

    'address'     => 'University Avenue, Manila, Philippines',
    'phone'       => '+63 (2) 8555 0142',
    'email'       => 'registrar@ygu.example.com',
    'hours'       => 'Monday to Friday, 8:00 AM to 5:00 PM',
];

$PUBLIC_NAV_GROUPS = [
    'About' => [
        'About YGU' => 'about.php',
        'Campus and Facilities' => 'about.php#facilities',
        'Contact' => 'contact.php',
    ],
    'Academics' => [
        'Degree Programs' => 'programs.php',
        'Academic Calendar' => 'calendar.php',
    ],
];

$EXAMPLE_DEGREE_PROGRAMS = [
    ['business-administration', 'Bachelor of Science in Business Administration',
     'Study how organizations make decisions, manage operations and reach customers.',
     ['Marketing', 'Business finance', 'Operations management']],
    ['accountancy', 'Bachelor of Science in Accountancy',
     'Learn how to prepare financial statements and examine the records behind them.',
     ['Financial accounting', 'Auditing', 'Taxation']],
    ['secondary-education', 'Bachelor of Secondary Education',
     'Prepare to teach in secondary schools through lesson planning, assessment and teaching practice.',
     ['Curriculum planning', 'Classroom assessment', 'Practice teaching']],
    ['hospitality-management', 'Bachelor of Science in Hospitality Management',
     'Learn how hotels, restaurants and event venues deliver and manage guest services.',
     ['Hotel operations', 'Food and beverage service', 'Events management']],
];

$CAMPUS_NEWS = [
    [
        'id' => 'online-enrollment',
        'image' => 'assets/img/highlight_1.jpg',
        'alt' => 'Students attending a lecture',
        'title' => 'Online enrollment is open for A.Y. ' . $BRAND['school_year'],
        'summary' => 'New students and transferees can submit their admission requirements online.',
        'details' => 'Choose your program and upload the documents listed for your applicant type. Save the reference number you receive so the Admissions Office can locate your application when you follow up.',
        'link' => 'admissions.php',
        'link_label' => 'View admission steps',
    ],
    [
        'id' => 'library-hours',
        'image' => 'assets/img/highlight_2.jpg',
        'alt' => 'Rows of bookshelves in a library',
        'title' => 'Extended library hours during examination weeks',
        'summary' => 'Study areas and learning resources stay open longer so every student can prepare with confidence.',
        'details' => 'Students can use the library and study commons to review course material and prepare for exams. Check the academic calendar for exam dates and contact the university to confirm library hours before visiting.',
        'link' => 'calendar.php',
        'link_label' => 'Check exam dates',
    ],
    [
        'id' => 'degree-programs',
        'image' => 'assets/img/highlight_3.jpg',
        'alt' => 'Graduates seated at a commencement ceremony',
        'title' => "Meet the programs that shape tomorrow's graduates",
        'summary' => 'From information technology to computer science, discover where your studies can take you.',
        'details' => 'Information Technology covers web and application development, databases and networking. Computer Science explores algorithms, data structures and software design. Compare the two degree programs to see which subjects align with your interests.',
        'link' => 'programs.php',
        'link_label' => 'Compare degree programs',
    ],
];

/* Academic calendar: [start date, end date or null, title, type] */
$CALENDAR = [
    ['2026-06-08', '2026-07-31', 'Enrollment period, 1st Semester',   'Enrollment'],
    ['2026-08-03', null,         'First day of classes, 1st Semester', 'Classes'],
    ['2026-09-21', '2026-09-25', 'Midterm examinations',              'Exams'],
    ['2026-11-30', null,         'Bonifacio Day (no classes)',        'Holiday'],
    ['2026-12-07', '2026-12-11', 'Final examinations, 1st Semester',  'Exams'],
    ['2026-12-12', null,         'End of 1st Semester',               'Classes'],
    ['2026-12-21', '2027-01-03', 'Christmas break',                   'Holiday'],
    ['2027-01-04', '2027-01-15', 'Enrollment period, 2nd Semester',   'Enrollment'],
    ['2027-01-18', null,         'First day of classes, 2nd Semester', 'Classes'],
    ['2027-03-15', '2027-03-19', 'Midterm examinations',              'Exams'],
    ['2027-05-17', '2027-05-21', 'Final examinations, 2nd Semester',  'Exams'],
    ['2027-05-29', null,         'Commencement exercises',            'Event'],
];

// Escape text before inserting it into HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
