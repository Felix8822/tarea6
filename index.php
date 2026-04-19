<?php

/**
 * Clase TaskManager
 * Gestiona una lista de tareas
 * 
 * @author Tu Nombre
 * @version 1.0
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
}

$manager = new TaskManager();
$manager->addTask("Estudiar PHP");
$manager->addTask("Hacer la tarea");

print_r($manager->getTasks());