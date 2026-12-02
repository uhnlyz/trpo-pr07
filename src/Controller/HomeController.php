<?php
declare(strict_types=1);

final class HomeController
{
    public function __construct(private array $pageData)
    {
    }

    public function index(): array
    {
        return $this->pageData;
    }
    public function about(): array
    {
        return $this->pageData + ['title' => 'О магазине'];
    }
}
