<?php

namespace App;
use App\Model\Database;
use Twig\Environment;

class Router
{
    /**
     * @var Environment
     */
    private Environment $twig;

    /**
     * @var Database
     */
    private Database $database;

    /**
     * @param Environment $twig
     * @param Database $database
     */
    public function __construct(Environment $twig, Database $database)
    {
        $this->twig = $twig;
        $this->database = $database;
    }

    public function process(string $page, ?int $id): string
    {
        return match ($page) {
            'index' => $this->process_index(),
            'employees' => $this->process_employees(),
            'employee_detail' => $this->process_employee_detail($id),
            'accounts' => $this->process_accounts($id),
            default => $this->process_error(),
        };
    }

    private function process_index(): string
    {
        $template = 'index.html.twig';
        $args = [
            'employees' => $this->database->getNewestEmployees(2),
        ];
        return $this->twig->render($template, $args);
    }

    private function process_employees(): string
    {
        $template = 'employees.html.twig';
        $args = [
            'employees' => $this->database->getEmployees(),
        ];
        return $this->twig->render($template, $args);
    }

    private function process_employee_detail(string $id): string
    {
        $template = 'employee_detail.html.twig';
        $args = [
            'employee' => $this->database->getEmployee($id),
        ];
        return $this->twig->render($template, $args);
    }

    private function process_accounts(string $id): string
    {
        $template = 'accounts.html.twig';
        $args = [
            'employee' => $this->database->getEmployee($id)
        ];
        return $this->twig->render($template, $args);
    }

    private function process_error(): string
    {
        $template = 'error.html.twig';
        return $this->twig->render($template);
    }

}