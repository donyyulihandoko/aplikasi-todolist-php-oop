<?php

require_once __DIR__ . "/../Entity/TodoList.php";
require_once __DIR__ . "/../Repository/TodolistRepository.php";
require_once __DIR__ . "/../Service/TodoListService.php";

use Entity\Todolist;
use Repository\TodolistRepositoryImpl;
use Service\TodolistServiceImpl;

function testShowTodolist()
{
    $todolistRepository = new TodolistRepositoryImpl();
    $todolistRepository->todolist[1] = new Todolist('Belajar PHP Dasar');
    $todolistRepository->todolist[2] = new Todolist('Belajar PHP Dasar');
    $todolistRepository->todolist[3] = new Todolist('Belajar PHP Dasar');
    $todolistRepository->todolist[4] = new Todolist('Belajar PHP Dasar');

    $todolistService = new TodolistServiceImpl($todolistRepository);
    $todolistService->showTodolist();
}

// testShowTodolist();

function testAddTodolist()
{
    $todolistRepository = new TodolistRepositoryImpl();
    $todolistService = new TodolistServiceImpl($todolistRepository);

    $todolistService->addTodolist("Belajar PHP OOP");
    $todolistService->addTodolist("Belajar PHP Database");
    $todolistService->addTodolist("Belajar PHP Web");
    testShowTodolist();
}

function testRemoveTodolist()
{
    $todolistRepository = new TodolistRepositoryImpl();
    $todolistService = new TodolistServiceImpl($todolistRepository);

    $todolistService->addTodolist("Belajar PHP OOP");
    $todolistService->addTodolist("Belajar PHP Database");
    $todolistService->addTodolist("Belajar PHP Web");
    $todolistService->addTodolist("Belajar PHP Unit Test");


    $todolistService->showTodolist();

    $todolistService->removeTodolist(1);
    $todolistService->showTodolist();

    $todolistService->removeTodolist(9);
    $todolistService->showTodolist();

    $todolistService->removeTodolist(2);
    $todolistService->showTodolist();
}

testRemoveTodolist();
