<?php
/**
 * index.php - READ: display saved student records.
 */
session_start();
require __DIR__ . '/db.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$students = [];
$loadError = null;

try {
    $stmt = $pdo->query('SELECT id, student_number, first_name, last_name, email, birthdate, course, year_level, address, status, created_at
                         FROM students ORDER BY created_at DESC, id DESC');
    $students = $stmt->fetchAll();
} catch (PDOException $ex) {
    error_log('Select failed: ' . $ex->getMessage());
    $loadError = 'The student records could not be loaded. Make sure project.sql has been imported.';
}

$badge = ['Enrolled' => 'text-bg-success', 'Inactive' => 'text-bg-secondary', 'Graduated' => 'text-bg-primary'];

$pageTitle  = 'Student records';
$activePage = 'records';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="page-title mb-1">Student records</h1>
    <p class="text-muted mb-0"><?= count($students) ?> <?= count($students) === 1 ? 'student' : 'students' ?> on record</p>
  </div>
  <a href="create.php" class="btn btn-brand">Add a student</a>
</div>

<?php if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if ($loadError): ?>
  <div class="alert alert-danger" role="alert"><?= e($loadError) ?></div>

<?php elseif (!$students): ?>
  <div class="empty-state text-center">
    <p class="fs-5 mb-1">No records found.</p>
    <p class="text-muted">No students have been added yet. Add the first student to get started.</p>
    <a href="create.php" class="btn btn-brand">Add a student</a>
  </div>

<?php else: ?>
  <div class="table-panel">
    <table class="table table-hover align-middle mb-0 responsive-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Student no.</th>
          <th>Name</th>
          <th>Email</th>
          <th>Birthdate</th>
          <th>Course</th>
          <th>Year</th>
          <th>Address</th>
          <th>Status</th>
          <th>Date added</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td data-label="ID"><?= e($s['id']) ?></td>
            <td data-label="Student no."><?= e($s['student_number']) ?></td>
            <td data-label="Name" class="fw-semibold"><?= e($s['last_name'] . ', ' . $s['first_name']) ?></td>
            <td data-label="Email"><?= e($s['email']) ?></td>
            <td data-label="Birthdate"><?= e(date('M j, Y', strtotime($s['birthdate']))) ?></td>
            <td data-label="Course"><?= e($s['course']) ?></td>
            <td data-label="Year"><?= e($s['year_level']) ?></td>
            <td data-label="Address"><?= e($s['address']) ?></td>
            <td data-label="Status">
              <span class="badge <?= $badge[$s['status']] ?? 'text-bg-secondary' ?>"><?= e($s['status']) ?></span>
            </td>
            <td data-label="Date added"><?= e(date('M j, Y', strtotime($s['created_at']))) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>