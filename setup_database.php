<?php
// Auto-setup script for CodeIgniter Assignment Database
echo "🚀 CodeIgniter Assignment - Auto Database Setup\n";
echo "================================================\n\n";

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$db_name = 'ci_assignment';

echo "📡 Connecting to MySQL server...\n";

// Connect to MySQL (without selecting database)
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("❌ MySQL Connection Failed: " . $conn->connect_error . "\n");
}

echo "✅ Connected to MySQL server successfully!\n\n";

// Check if database exists
echo "🔍 Checking if database '$db_name' exists...\n";
$db_check = $conn->query("SHOW DATABASES LIKE '$db_name'");

if ($db_check->num_rows > 0) {
    echo "✅ Database '$db_name' already exists!\n";
} else {
    echo "📦 Creating database '$db_name'...\n";
    if ($conn->query("CREATE DATABASE $db_name CHARACTER SET utf8 COLLATE utf8_general_ci")) {
        echo "✅ Database '$db_name' created successfully!\n";
    } else {
        die("❌ Failed to create database: " . $conn->error . "\n");
    }
}

// Select the database
echo "\n🔗 Selecting database '$db_name'...\n";
$conn->select_db($db_name);

// Check if users table exists
echo "🔍 Checking if 'users' table exists...\n";
$table_check = $conn->query("SHOW TABLES LIKE 'users'");

if ($table_check->num_rows > 0) {
    echo "✅ Users table already exists!\n";

    // Check table structure
    echo "🔍 Verifying table structure...\n";
    $columns = $conn->query("DESCRIBE users");
    $required_columns = ['id', 'first_name', 'last_name', 'email', 'password', 'user_type', 'city', 'state', 'zip', 'is_profile_complete', 'created_at', 'updated_at'];

    $existing_columns = [];
    while ($col = $columns->fetch_assoc()) {
        $existing_columns[] = $col['Field'];
    }

    $missing_columns = array_diff($required_columns, $existing_columns);

    if (empty($missing_columns)) {
        echo "✅ Table structure is correct!\n";
    } else {
        echo "⚠️  Missing columns: " . implode(', ', $missing_columns) . "\n";
        echo "🔧 Please drop and recreate the table using the SQL file.\n";
    }
} else {
    echo "📋 Creating 'users' table...\n";

    $create_table_sql = "
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        user_type ENUM('employee', 'dealer') NOT NULL,
        city VARCHAR(100) NULL,
        state VARCHAR(100) NULL,
        zip VARCHAR(20) NULL,
        is_profile_complete TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";

    if ($conn->query($create_table_sql)) {
        echo "✅ Users table created successfully!\n";

        // Create indexes
        echo "🔧 Creating database indexes...\n";
        $conn->query("CREATE INDEX idx_email ON users(email)");
        $conn->query("CREATE INDEX idx_user_type ON users(user_type)");
        $conn->query("CREATE INDEX idx_zip ON users(zip)");
        echo "✅ Indexes created!\n";

        // Insert sample data
        echo "📝 Inserting sample data...\n";
        $sample_data = [
            ['John', 'Doe', 'john@example.com', password_hash('password', PASSWORD_DEFAULT), 'employee', NULL, NULL, NULL, 1],
            ['Jane', 'Smith', 'jane@example.com', password_hash('password', PASSWORD_DEFAULT), 'dealer', 'New York', 'NY', '10001', 1],
            ['Bob', 'Johnson', 'bob@example.com', password_hash('password', PASSWORD_DEFAULT), 'dealer', 'Los Angeles', 'CA', '90210', 1],
            ['Alice', 'Brown', 'alice@example.com', password_hash('password', PASSWORD_DEFAULT), 'dealer', 'Chicago', 'IL', '60601', 1],
            ['Charlie', 'Wilson', 'charlie@example.com', password_hash('password', PASSWORD_DEFAULT), 'dealer', 'Houston', 'TX', '77001', 1]
        ];

        $insert_sql = "INSERT INTO users (first_name, last_name, email, password, user_type, city, state, zip, is_profile_complete) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);

        foreach ($sample_data as $user) {
            $stmt->bind_param("sssssssss", $user[0], $user[1], $user[2], $user[3], $user[4], $user[5], $user[6], $user[7], $user[8]);
            $stmt->execute();
        }

        $stmt->close();
        echo "✅ Sample data inserted!\n";
    } else {
        die("❌ Failed to create table: " . $conn->error . "\n");
    }
}

$conn->close();

echo "\n🎉 Database setup completed successfully!\n";
echo "================================================\n";
echo "📋 Test Accounts:\n";
echo "   Employee: john@example.com / password\n";
echo "   Dealers: jane@example.com, bob@example.com, alice@example.com, charlie@example.com / password\n\n";
echo "🌐 Test your application:\n";
echo "   http://localhost/Projects/ci-assignment/index.php/register\n";
echo "   http://localhost/Projects/ci-assignment/index.php/login\n\n";
echo "✅ Your CodeIgniter assignment is ready to use!\n";
