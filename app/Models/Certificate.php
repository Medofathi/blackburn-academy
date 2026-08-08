<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class Certificate extends Model
{
    protected string $table = 'certificates';
    protected string $primaryKey = 'id';

    public function findByEnrollment(int $enrollmentId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE enrollment_id = :enrollment_id LIMIT 1";
        $row = $this->query($sql, ['enrollment_id' => $enrollmentId])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findDetailed(int $certificateId): ?array
    {
        $sql = "SELECT cert.*, e.student_id, e.course_id, e.completed_at,
                       c.slug AS course_slug, c.instructor_id,
                       u.email AS student_email
                FROM {$this->table} cert
                INNER JOIN enrollments e ON e.id = cert.enrollment_id
                INNER JOIN courses c ON c.id = e.course_id
                INNER JOIN users u ON u.id = e.student_id
                WHERE cert.id = :id
                LIMIT 1";
        $row = $this->query($sql, ['id' => $certificateId])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByVerificationCode(string $code): ?array
    {
        $sql = "SELECT cert.*, e.student_id, e.course_id, e.completed_at,
                       c.slug AS course_slug,
                       CONCAT_WS(' ', i.first_name, i.last_name) AS instructor_name
                FROM {$this->table} cert
                INNER JOIN enrollments e ON e.id = cert.enrollment_id
                INNER JOIN courses c ON c.id = e.course_id
                LEFT JOIN users i ON i.id = c.instructor_id
                WHERE cert.verification_code = :code
                LIMIT 1";
        $row = $this->query($sql, ['code' => $code])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function forStudent(int $studentId): array
    {
        $sql = "SELECT cert.*, e.student_id, e.course_id, e.completed_at,
                       c.slug AS course_slug,
                       CONCAT_WS(' ', i.first_name, i.last_name) AS instructor_name
                FROM {$this->table} cert
                INNER JOIN enrollments e ON e.id = cert.enrollment_id
                INNER JOIN courses c ON c.id = e.course_id
                LEFT JOIN users i ON i.id = c.instructor_id
                WHERE e.student_id = :student_id
                ORDER BY cert.issued_at DESC, cert.id DESC";
        return $this->query($sql, ['student_id' => $studentId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allDetailed(): array
    {
        $sql = "SELECT cert.*, e.student_id, e.course_id, e.completed_at,
                       u.email AS student_email,
                       c.slug AS course_slug,
                       CONCAT_WS(' ', i.first_name, i.last_name) AS instructor_name
                FROM {$this->table} cert
                INNER JOIN enrollments e ON e.id = cert.enrollment_id
                INNER JOIN users u ON u.id = e.student_id
                INNER JOIN courses c ON c.id = e.course_id
                LEFT JOIN users i ON i.id = c.instructor_id
                ORDER BY cert.issued_at DESC, cert.id DESC";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createCertificate(array $data): bool
    {
        return $this->create($data);
    }

    public function revoke(int $certificateId, int $adminId): bool
    {
        return $this->update($certificateId, [
            'revoked_at' => date('Y-m-d H:i:s'),
            'revoked_by' => $adminId,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function restore(int $certificateId): bool
    {
        return $this->update($certificateId, [
            'revoked_at' => null,
            'revoked_by' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
