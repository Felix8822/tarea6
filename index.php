<?php

/**
 * Clase TaskManager
 * Gestiona una lista de tareas
 * 
 * @author Tu Nombre
 * @version 1.1
 */
class TaskManager {
    private $tasks = [];

    /**
     * Añade una tarea al listado
     * 
     * @param string $task Nombre de la tarea
     * @return void
     */
    public function addTask($task) {
        $this->tasks[] = $task;
    }

    /**
     * Devuelve todas las tareas
     * 
     * @return array Lista de tareas
     */
    public function getTasks() {
        return $this->tasks;
    }
    /**
     * Cuenta el número de tareas
     * 
     * @return int Número total de tareas
     */
    public function countTasks() {
        return count($this->tasks);
    }
    /**
 * Busca una tarea por su nombre
 * 
 * @param string $keyword Palabra clave a buscar
 * @return array Lista de tareas que coinciden
 */
public function searchTask($keyword) {
    $result = [];

    foreach ($this->tasks as $task) {
        if (stripos($task, $keyword) !== false) {
            $result[] = $task;
        }
    }

    return $result;
}
}

$manager = new TaskManager();
$manager->addTask("Estudiar PHP");
$manager->addTask("Hacer la tarea");

print_r($manager->getTasks());