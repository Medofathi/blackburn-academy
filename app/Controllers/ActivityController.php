<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Services\ActivityTableService;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ActivityController extends Controller
{
    public function save(): void
    {
        if (!$this->requireStudentJson() || !$this->verifyCsrf()) {
            return;
        }

        $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($contentLength > ActivityTableService::MAX_REQUEST_BYTES) {
            $this->json(['success' => false, 'message' => 'The activity response is too large.'], 413);
            return;
        }

        $blockId = (int)($this->request->post('block_id') ?? 0);
        $responses = $this->request->post('responses') ?? [];
        if ($blockId <= 0 || !is_array($responses)) {
            $this->json(['success' => false, 'message' => 'Invalid activity response.'], 422);
            return;
        }

        try {
            $result = (new ActivityTableService())->save((int)Auth::id(), $blockId, $responses);
            $record = $result['record'];
            $this->json([
                'success' => true,
                'message' => $result['message'],
                'completion_percent' => $result['completion_percent'],
                'is_complete' => $result['is_complete'],
                'updated_at' => $record['updated_at'] ?? date('Y-m-d H:i:s'),
                'submitted_at' => $record['submitted_at'] ?? null,
            ]);
        } catch (InvalidArgumentException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        } catch (RuntimeException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 403);
        } catch (Throwable) {
            $this->json(['success' => false, 'message' => 'Unable to save this activity right now.'], 500);
        }
    }

    public function reset(): void
    {
        if (!$this->requireStudentJson() || !$this->verifyCsrf()) {
            return;
        }

        $blockId = (int)($this->request->post('block_id') ?? 0);
        if ($blockId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid activity.'], 422);
            return;
        }

        try {
            (new ActivityTableService())->reset((int)Auth::id(), $blockId);
            $this->json([
                'success' => true,
                'message' => 'Your saved answers have been cleared.',
                'completion_percent' => 0,
                'is_complete' => false,
            ]);
        } catch (RuntimeException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 403);
        } catch (Throwable) {
            $this->json(['success' => false, 'message' => 'Unable to clear this activity right now.'], 500);
        }
    }

    private function requireStudentJson(): bool
    {
        if (!Auth::check()) {
            $this->json(['success' => false, 'message' => 'Please sign in to save this activity.'], 401);
            return false;
        }
        if (!Auth::isStudent()) {
            $this->json(['success' => false, 'message' => 'Only student accounts can save activity responses.'], 403);
            return false;
        }

        return true;
    }

    private function verifyCsrf(): bool
    {
        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token. Refresh the page and try again.'], 400);
            return false;
        }

        return true;
    }
}
