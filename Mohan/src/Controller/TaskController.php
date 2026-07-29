<?php

namespace App\Controller;

use App\Core\Auth;
use App\Service\TaskService;
use Exception;
use Throwable;

/**
 * Receives the request from the Router, calls TaskService, and sends the response via a Template.
 * Never writes SQL and contains no complex logic.
 */
class TaskController
{
    private TaskService $taskService;

    public function __construct()
    {
        Auth::start();
        $this->requireAuth();
        $this->taskService = new TaskService();
    }

    private function requireAuth(): void
    {
        if (!Auth::check()) {
            redirect('/login');
        }
    }

    public function index(): void
    {
        $tasks = $this->taskService->getAllTasks(Auth::id());
        render('tasks/index', ['title' => 'Tasks', 'tasks' => $tasks]);
    }

    public function create(): void
    {
        render('tasks/create', ['title' => 'New Task']);
    }

    public function store(): void
    {
        try {
            Auth::verifyCsrf($_POST[Auth::csrfFieldName()] ?? null);

            $this->taskService->createTask(
                Auth::id(),
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['priority'] ?? 'medium'
            );

            flash_set('success', 'Task created successfully.');
            redirect('/');
        } catch (Exception $e) {
            render('tasks/create', ['title' => 'New Task', 'error' => $e->getMessage(), 'old' => $_POST]);
        } catch (Throwable $e) {
            log_error($e);
            render('tasks/create', ['title' => 'New Task', 'error' => 'An unexpected error occurred.', 'old' => $_POST]);
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $task = $this->taskService->getTask($id);

        if (!$task) {
            flash_set('danger', 'Task not found.');
            redirect('/');
        }

        render('tasks/edit', ['title' => 'Edit Task', 'task' => $task]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            Auth::verifyCsrf($_POST[Auth::csrfFieldName()] ?? null);

            $this->taskService->updateTask(
                $id,
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['priority'] ?? 'medium',
                $_POST['status'] ?? 'todo'
            );

            flash_set('success', 'Task updated successfully.');
            redirect('/');
        } catch (Exception $e) {
            $task = $this->taskService->getTask($id);
            render('tasks/edit', ['title' => 'Edit Task', 'task' => $task, 'error' => $e->getMessage()]);
        } catch (Throwable $e) {
            log_error($e);
            flash_set('danger', 'An unexpected error occurred.');
            redirect('/');
        }
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            $this->taskService->deleteTask($id);
            flash_set('success', 'Task deleted.');
        } catch (Throwable $e) {
            log_error($e);
            flash_set('danger', 'Could not delete the task.');
        }

        redirect('/');
    }

    public function toggleStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            $this->taskService->toggleStatus($id);
        } catch (Throwable $e) {
            log_error($e);
            flash_set('danger', 'Could not update the task status.');
        }

        redirect('/');
    }
}
