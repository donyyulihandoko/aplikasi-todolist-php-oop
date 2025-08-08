<?php

namespace View {

    use Service\TodolistService;
    use Helper\InputHelper;

    class TodolistView
    {
        private TodolistService $todolistService;

        public function __construct(TodolistService $todolistService)
        {
            $this->todolistService = $todolistService;
        }
        public function showTodolist(): void
        {
            while (true) {

                $this->todolistService->showTodolist();
                echo "Pilihan 1 : Tambah Data" . PHP_EOL;
                echo "Pilihan 2 : Hapus Data" . PHP_EOL;
                echo "Pilihan x: Keluar" . PHP_EOL;

                $pilihan = InputHelper::input("Pilihan");

                if ($pilihan == 1) {
                    $this->addTodolist();
                } else if ($pilihan == 2) {
                    $this->removeTodolist();
                } else if ($pilihan == "x") {
                    echo "Sampai Jumpa Lagi" . PHP_EOL;
                    break;
                } else {
                    echo "Pilihan Tidak Dimengerti" . PHP_EOL;
                }
            }
        }

        public function addTodolist(): void
        {
            echo "Menambah Todolist" . PHP_EOL;
            $todo = InputHelper::input("Todo (x untuk batal)");

            if ($todo == "x") {
                echo "Batal menambah Todolist" . PHP_EOL;
            } else {
                $this->todolistService->addTodolist($todo);
            }
        }

        public function removeTodolist(): void
        {
            echo "Menghapus Todolist" . PHP_EOL;
            $pilihan = InputHelper::input("Hapus Nomor : (x untuk batal)");
            if ($pilihan == 'x') {
                echo "Batal Menghapus Todolist" . PHP_EOL;
            } else {
                $success = $this->todolistService->removeTodolist($pilihan);
                if ($success) {
                    echo "Berhasil Menghapus Todolist dengan nomor $pilihan" . PHP_EOL;
                } else {
                    echo "Gagal Menghapus Todolist dengan nomor $pilihan" . PHP_EOL;
                }
            }
        }
    }
}
