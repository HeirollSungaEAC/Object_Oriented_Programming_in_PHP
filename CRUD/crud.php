<?php
class Database {
    private $host = "localhost";
    private $db_name = "oop_php_crud";
    private $username = "root";
    private $password = "";
    protected $conn;

    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name}", 
                                  $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection error: " . $e->getMessage());
        }
    }

    // Create
    public function create($table, $fields) {
        $columns = implode(", ", array_keys($fields));
        $placeholders = ":" . implode(", :", array_keys($fields));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($fields);
    }

    // Read
    public function read($table) {
        $sql = "SELECT * FROM $table";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($table, $fields, $id) {
        $set = "";
        foreach ($fields as $key => $value) {
            $set .= "$key=:$key, ";
        }
        $set = rtrim($set, ", ");
        $sql = "UPDATE $table SET $set WHERE id=:id";
        $fields['id'] = $id;
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($fields);
    }

    // Delete
    public function delete($table, $id) {
        $sql = "DELETE FROM $table WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

class Student extends Database {
    protected $table = "students";

    public function getAllStudents() {
        return $this->read($this->table);
    }

    public function addStudent($name, $email) {
        return $this->create($this->table, ["name" => $name, "email" => $email]);
    }

    public function updateStudent($id, $name, $email) {
        return $this->update($this->table, ["name" => $name, "email" => $email], $id);
    }

    public function deleteStudent($id) {
        return $this->delete($this->table, $id);
    }
}

class Attendance extends Database {
    protected $table = "attendance";

    public function getAllAttendance() {
        return $this->read($this->table);
    }

    public function addAttendance($student_id, $date, $status) {
        return $this->create($this->table, [
            "student_id" => $student_id,
            "date" => $date,
            "status" => $status
        ]);
    }

    public function updateAttendance($id, $student_id, $date, $status) {
        return $this->update($this->table, [
            "student_id" => $student_id,
            "date" => $date,
            "status" => $status
        ], $id);
    }

    public function deleteAttendance($id) {
        return $this->delete($this->table, $id);
    }
}

$student = new Student();
$attendance = new Attendance();

// Add Student
if (isset($_POST['addStudent'])) {
    $student->addStudent($_POST['name'], $_POST['email']);
}

// Update Student
if (isset($_POST['updateStudent'])) {
    $student->updateStudent($_POST['id'], $_POST['name'], $_POST['email']);
}

// Delete Student
if (isset($_GET['deleteStudent'])) {
    $student->deleteStudent($_GET['deleteStudent']);
}

// Add Attendance
if (isset($_POST['addAttendance'])) {
    $attendance->addAttendance($_POST['student_id'], $_POST['date'], $_POST['status']);
}

// Delete Attendance
if (isset($_GET['deleteAttendance'])) {
    $attendance->deleteAttendance($_GET['deleteAttendance']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Management CRUD</title>
</head>
<body>
    <h2>Add Student</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="email" name="email" placeholder="Student Email" required>
        <button type="submit" name="addStudent">Add</button>
    </form>

    <h2>Students</h2>
    <ul>
        <?php foreach ($student->getAllStudents() as $s): ?>
            <li>
                <?= $s['id'] ?> - <?= $s['name'] ?> (<?= $s['email'] ?>)
                <a href="?deleteStudent=<?= $s['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Add Attendance</h2>
    <form method="POST">
        <select name="student_id" required>
            <?php foreach ($student->getAllStudents() as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" required>
        <select name="status" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit" name="addAttendance">Add</button>
    </form>

    <h2>Attendance Records</h2>
    <ul>
        <?php foreach ($attendance->getAllAttendance() as $a): ?>
            <li>
                <?= $a['id'] ?> - Student ID: <?= $a['student_id'] ?> - <?= $a['date'] ?> (<?= $a['status'] ?>)
                <a href="?deleteAttendance=<?= $a['id'] ?>">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
