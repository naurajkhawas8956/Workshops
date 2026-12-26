-- Week 4: Courses table for the Padhai Ghar workshop.
-- phpMyAdmin: click your database, open SQL (or Import), paste/choose this file, click Go.
-- If you already have a Courses table from Week 3 with other column names,
-- do NOT run this. Tell Claude your column names instead.

CREATE TABLE IF NOT EXISTS Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseTitle VARCHAR(150) NOT NULL,
    CourseDescription VARCHAR(255) NULL,
    Level VARCHAR(20) NOT NULL,
    Length INT NOT NULL,
    CourseImage VARCHAR(255) NULL
);

-- Run these inserts only when the table is empty.
INSERT INTO Courses (CourseTitle, CourseDescription, Level, Length, CourseImage) VALUES
('Web Development Basics', 'Learn HTML and CSS to build your first web pages.', 'Beginner', 6, 'images/course-web.svg'),
('Databases', 'Understand tables, keys and simple SQL queries.', 'Beginner', 5, 'images/course-data.svg'),
('Programming Basics', 'Practise variables, loops and functions.', 'Beginner', 4, 'images/course-code.svg'),
('Advanced SQL Queries', 'Write joins, grouping and subqueries with confidence.', 'Intermediate', 4, 'images/course-data.svg');
