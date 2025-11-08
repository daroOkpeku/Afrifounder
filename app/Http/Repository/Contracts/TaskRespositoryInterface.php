<?php


namespace App\Http\Repository\Contracts;

interface TaskRespositoryInterface
{

    public function createtask($validated);
    public function fetchalltask($validated);
    public function edittask($validated);
}
