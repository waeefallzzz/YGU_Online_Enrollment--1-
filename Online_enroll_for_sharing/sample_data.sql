-- Course catalog and optional announcements for Young Gods University.
-- Import into the online_enroll database from phpMyAdmin (Import tab).
-- Safe to run more than once. Existing course codes are kept.

CREATE TABLE IF NOT EXISTS announcements_tbl (
  ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  body TEXT NOT NULL,
  posted_by VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Remove the original practice entry only when no enrollment uses it.
DELETE FROM subjecttbl
WHERE subjectcode = 'CS 103' AND subjecttitle = 'Farenheit' AND course_con = 'bsit'
  AND NOT EXISTS (
    SELECT 1 FROM student_subject
    WHERE subjects REGEXP '(^|,)[[:space:]]*CS 103[[:space:]]*(,|$)'
  );

-- Keep the codes and units used by existing enrollments.
UPDATE subjecttbl
SET description = 'File structures, access methods and data organization.'
WHERE subjectcode = 'IT201' AND description IN ('asdasdasd', 'd');
UPDATE subjecttbl
SET subjecttitle = 'File Management', description = 'Managing files, directories and storage.'
WHERE subjectcode = 'IT202' AND subjecttitle = 'File Manage' AND description = 'asdsadsad';

-- Clear only the demo timetable values distributed with this project.
UPDATE subjecttbl SET room = '', day = '', time = '', instructor = ''
WHERE (subjectcode, room, day, time, instructor) IN (
  ('IT101', 'Rm 101', 'Tue / Thu', '8:00 AM - 9:30 AM', 'Prof. M. Reyes'),
  ('IT102', 'Lab 1', 'Mon / Wed', '10:00 AM - 11:30 AM', 'Prof. J. Cruz'),
  ('IT201', 'Rm 201', 'Mon / Wed', '8:00 AM - 9:30 AM', 'Prof. A. Santos'),
  ('IT202', 'Rm 202', 'Tue / Thu', '10:00 AM - 11:30 AM', 'Prof. B. Ramos'),
  ('IT203', 'Lab 2', 'Tue / Thu', '1:00 PM - 2:30 PM', 'Prof. L. Garcia'),
  ('CS101', 'Rm 105', 'Fri', '8:00 AM - 11:00 AM', 'Prof. R. Mendoza'),
  ('CS102', 'Lab 3', 'Mon / Wed', '1:00 PM - 2:30 PM', 'Prof. E. Bautista')
) OR (
  subjectcode IN ('IT204', 'IT205', 'IT206', 'CS104', 'CS201', 'CS202')
  AND room = 'TBA' AND day = 'TBA' AND time = 'TBA' AND instructor = 'TBA'
);

-- Course titles follow the CHED computing guidelines and published BSIT and BSCS curricula.
-- Keep schedules and instructors blank until the Registrar assigns them.
INSERT INTO subjecttbl (subjectcode, subjecttitle, numofunits, room, time, instructor, day, islab, istutorial, description, course_con)
SELECT seed.code, seed.title, '3', '', '', '', '', seed.lab, 0, seed.description, seed.program
FROM (
  SELECT 'IT101' AS code, 'Introduction to Computing' AS title, 0 AS lab,
         'Introduces computer systems, software and the computing profession.' AS description, 'bsit' AS program
  UNION ALL SELECT 'IT102', 'Computer Programming 1', 1, 'Practice solving problems with variables, conditions, loops and functions.', 'bsit'
  UNION ALL SELECT 'IT103', 'Computer Programming 2', 1, 'Build and test programs using collections, libraries and reusable functions.', 'bsit'
  UNION ALL SELECT 'IT104', 'Data Structures and Algorithms', 1, 'Implement lists, stacks, queues and trees, and compare search and sort algorithms.', 'bsit'
  UNION ALL SELECT 'IT203', 'Database Management Systems', 1, 'Design relational databases and query them with SQL.', 'bsit'
  UNION ALL SELECT 'IT204', 'Web Development', 1, 'Build web pages and applications using HTML, CSS and scripting.', 'bsit'
  UNION ALL SELECT 'IT205', 'Computer Networks', 1, 'Study network models, IP addressing and network troubleshooting.', 'bsit'
  UNION ALL SELECT 'IT206', 'Information Security Fundamentals', 0, 'Identify security risks and choose controls to protect information.', 'bsit'
  UNION ALL SELECT 'IT207', 'Applications Development and Emerging Technologies', 1, 'Build and test applications using current development tools and platforms.', 'bsit'
  UNION ALL SELECT 'IT208', 'Human-Computer Interaction', 0, 'Design interfaces around user needs and evaluate their usability.', 'bsit'
  UNION ALL SELECT 'CS101', 'Discrete Mathematics', 0, 'Study logic, sets, relations and counting techniques.', 'bscs'
  UNION ALL SELECT 'CS102', 'Data Structures and Algorithms', 1, 'Analyze arrays, lists, trees, sorting and searching.', 'bscs'
  UNION ALL SELECT 'CS104', 'Object-Oriented Programming', 1, 'Design and test programs using classes and objects.', 'bscs'
  UNION ALL SELECT 'CS105', 'Introduction to Computing', 0, 'Explore computing concepts, computer systems and the computing profession.', 'bscs'
  UNION ALL SELECT 'CS106', 'Fundamentals of Programming', 1, 'Write and debug programs using basic control structures and functions.', 'bscs'
  UNION ALL SELECT 'CS107', 'Intermediate Programming', 1, 'Develop programs using standard libraries, collections and modular design.', 'bscs'
  UNION ALL SELECT 'CS108', 'Information Management', 1, 'Model, store and retrieve information using relational databases.', 'bscs'
  UNION ALL SELECT 'CS201', 'Operating Systems', 0, 'Study processes, memory management and file systems.', 'bscs'
  UNION ALL SELECT 'CS202', 'Software Engineering', 0, 'Study software requirements, design, testing and team development.', 'bscs'
  UNION ALL SELECT 'CS203', 'Applications Development and Emerging Technologies', 1, 'Develop applications with modern tools and evaluate emerging platforms.', 'bscs'
  UNION ALL SELECT 'CS204', 'Computer Organization and Architecture', 0, 'Study processor components, instruction sets and memory organization.', 'bscs'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM subjecttbl WHERE subjectcode = seed.code);

-- Sample announcements (added only if there are none yet)
INSERT INTO announcements_tbl (title, body, posted_by, created_at)
SELECT * FROM (
  SELECT 'Final examinations: December 7 to 11' AS title,
         'Final examinations for the 1st Semester will be held from December 7 to 11. Please check your class schedule for your exam times.' AS body,
         'admins' AS posted_by, '2026-11-18 09:00:00' AS created_at
  UNION ALL
  SELECT 'No classes on November 30',
         'Classes are suspended on November 30 in observance of Bonifacio Day. Regular classes resume on December 1.',
         'admins', '2026-11-20 14:30:00'
  UNION ALL
  SELECT '2nd Semester enrollment opens January 4',
         'Online enrollment for the 2nd Semester runs from January 4 to 15. Log in to the student portal and open Enroll Now to choose your subjects.',
         'admins', '2026-11-23 10:00:00'
) AS seed
WHERE (SELECT COUNT(*) FROM announcements_tbl) = 0;
