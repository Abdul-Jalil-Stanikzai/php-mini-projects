USE lecture12;

INSERT IGNORE INTO students (name, email, department) VALUES
    ('Amina Ahmad', 'amina@example.test', 'Computer Science'),
    ('Bilal Karim', 'bilal@example.test', 'Software Engineering'),
    ('Sara Noor', 'sara@example.test', 'Information Technology'),
    ('Omar Khan', 'omar@example.test', 'Computer Science'),
    ('Laila Ali', 'laila@example.test', 'Software Engineering'),
    ('Yusuf Aziz', 'yusuf@example.test', 'Information Technology'),
    ('Maryam Rahim', 'maryam@example.test', 'Computer Science'),
    ('Farid Zia', 'farid@example.test', 'Software Engineering'),
    ('Nadia Amin', 'nadia@example.test', 'Information Technology'),
    ('Hassan Safi', 'hassan@example.test', 'Computer Science'),
    ('Zahra Akbar', 'zahra@example.test', 'Software Engineering'),
    ('Hamid Nasir', 'hamid@example.test', 'Information Technology');

INSERT IGNORE INTO articles (id, title, body) VALUES
    (1, 'Library orientation', 'Visit the campus library to learn about borrowing books, using study rooms, and accessing the digital library catalogue.'),
    (2, 'Programming lab hours', 'The programming lab opens in the afternoons for PHP practice, database exercises, and help with course projects.'),
    (3, 'Student project exhibition', 'Students can present their web development projects at the end of the semester. Register with the department before the exhibition.'),
    (4, 'Library research workshop', 'The workshop covers finding articles in the library catalogue, evaluating sources, and citing research for your assignments.');
