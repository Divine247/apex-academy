<?php
require_once __DIR__ . '/config/db.php';

echo "<h2>Setting up Apex College Database</h2>";

try {
    // 1. Create roles table
    $pdo->exec("CREATE TABLE IF NOT EXISTS roles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Roles table ready<br>";
    
    // Insert default roles if they don't exist
    $stmt = $pdo->prepare("INSERT IGNORE INTO roles (id, name) VALUES (1, 'Admin'), (2, 'Teacher'), (3, 'Parent'), (4, 'Student')");
    $stmt->execute();
    echo "✅ Default roles added<br>";
    
    // 2. Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Users table ready<br>";
    
    // 3. Create classes table
    $pdo->exec("CREATE TABLE IF NOT EXISTS classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Classes table ready<br>";

        // Create subjects table
    $pdo->exec("CREATE TABLE IF NOT EXISTS subjects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) NOT NULL UNIQUE,
        title VARCHAR(100) NOT NULL,
        class_id INT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Subjects table ready<br>";
    
    // 4. Create students table (if needed)
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        class_id INT,
        admission_number VARCHAR(50) UNIQUE,
        parent_name VARCHAR(100),
        parent_phone VARCHAR(20),
        address TEXT,
        date_of_birth DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Students table ready<br>";
    
    // 5. Create teachers table (if needed)
    $pdo->exec("CREATE TABLE IF NOT EXISTS teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        employee_id VARCHAR(50) UNIQUE,
        qualification VARCHAR(255),
        subject_specialization VARCHAR(255),
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Teachers table ready<br>";
    
    // 6. Create news table
    $pdo->exec("CREATE TABLE IF NOT EXISTS news (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        author_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ News table ready<br>";

    $pdo->exec("CREATE TABLE IF NOT EXISTS activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    entity_type VARCHAR(50) NULL,
    entity_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "✅ Activities table ready<br>";

    
    // Insert sample admin user if not exists
    $checkAdmin = $pdo->prepare("SELECT id FROM users WHERE email = 'admin@school.test'");
    $checkAdmin->execute();
    if (!$checkAdmin->fetch()) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin User', 'admin@school.test', $hashedPassword, 1]);
        echo "✅ Default admin created (Email: admin@school.test, Password: admin123)<br>";
    }
    
    // Insert sample classes
    $sampleClasses = [
        ['Grade 1 - A', 'First grade section A'],
        ['Grade 2 - A', 'Second grade section A'],
        ['Grade 3 - A', 'Third grade section A'],
        ['Grade 4 - A', 'Fourth grade section A'],
        ['Grade 5 - A', 'Fifth grade section A'],
        ['Grade 6 - A', 'Sixth grade section A'],
        ['Grade 7 - A', 'Seventh grade section A'],
        ['Grade 8 - A', 'Eighth grade section A'],
        ['Grade 9 - A', 'Ninth grade section A'],
        ['Grade 10 - A', 'Tenth grade section A']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO classes (name, description) VALUES (?, ?)");
    foreach ($sampleClasses as $class) {
        $stmt->execute([$class[0], $class[1]]);
    }
    echo "✅ Sample classes added<br>";
     
    // Insert sample subjects - ADD THIS SECTION HERE
    $sampleSubjects = [
        ['MATH101', 'Mathematics', 1, 'Basic mathematics - Numbers, addition, subtraction'],
        ['ENG101', 'English Language', 1, 'English reading, writing, and grammar'],
        ['SCI101', 'Science', 2, 'Introduction to basic scientific concepts'],
        ['SST101', 'Social Studies', 2, 'Community and environment studies'],
        ['MATH201', 'Advanced Mathematics', 5, 'Algebra and geometry fundamentals'],
        ['ENG201', 'English Literature', 5, 'Reading comprehension and creative writing'],
        ['PHY301', 'Physics', 8, 'Introduction to physics principles'],
        ['CHEM301', 'Chemistry', 8, 'Basic chemistry concepts'],
        ['BIO301', 'Biology', 8, 'Life sciences and human biology'],
        ['COMP101', 'Computer Studies', 6, 'Introduction to computers and typing']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO subjects (code, title, class_id, description) VALUES (?, ?, ?, ?)");
    foreach ($sampleSubjects as $subject) {
        $stmt->execute([$subject[0], $subject[1], $subject[2], $subject[3]]);
    }
    echo "✅ Sample subjects added<br>";
    
    // 7. Create materials table
    $pdo->exec("CREATE TABLE IF NOT EXISTS materials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        subject_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        url VARCHAR(500) DEFAULT NULL,
        uploaded_by INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
        FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Materials table ready<br>";

    // 8. Create assignments table
    $pdo->exec("CREATE TABLE IF NOT EXISTS assignments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        subject_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        description TEXT,
        due_date DATETIME DEFAULT NULL,
        created_by INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Assignments table ready<br>";

    // 9. Create grades table
    $pdo->exec("CREATE TABLE IF NOT EXISTS grades (
        id INT AUTO_INCREMENT PRIMARY KEY,
        assignment_id INT NOT NULL,
        student_id INT NOT NULL,
        grade DECIMAL(5,2) DEFAULT NULL,
        feedback TEXT,
        graded_at TIMESTAMP NULL DEFAULT NULL,
        FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Grades table ready<br>";

    // 10. Create timetable table
    $pdo->exec("CREATE TABLE IF NOT EXISTS timetable (
        id INT AUTO_INCREMENT PRIMARY KEY,
        teacher_id INT NOT NULL,
        day VARCHAR(10) NOT NULL,
        start_time TIME NOT NULL,
        end_time TIME NOT NULL,
        subject_id INT DEFAULT NULL,
        class_id INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Timetable table ready<br>";
    
    echo "<h3>🎉 Database setup complete!</h3>";
    echo "<a href='admin_dashboard.php'>Go to Admin Dashboard</a> | ";
    echo "<a href='admin_manage_classes.php'>Manage Classes</a> | ";
    echo "<a href='admin_manage_subjects.php'>Manage Subjects</a> | ";
    echo "<a href='admin_manage_users.php'>Manage Users</a>";
    
} catch (PDOException $e) {
    die("<h3>❌ Error setting up database:</h3> " . $e->getMessage());
}

?>