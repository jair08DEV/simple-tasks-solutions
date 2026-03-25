## Bugs encontrados
1. Solo suma horas de tareas, ignora subtareas. El dashboard muestra 31h en vez de el total real.
2. Validación dice nullable en vez de required al intentar crear tarea vacia.
3. Al marcar tarea como "terminada", sus subtareas quedan en su estado anterior.

## Solución BUG #01
En el modelo Project.php se encontro una función -> getTotalEstimatedHoursAttribute que estaba retornando solamente el parametro estimated_hours, se agrego la línea $subtaskHours = $this->tasks->flatMap->subtasks->sum('estimated_hours'); para que tambien sumara las horas de las subtareas y en el retorno devolver $taskHours + $subtaskHours;

## Solución BUG #02
En el controlador TaskController.php se encontro la función -> store en la cual estaba la validacion nullable, se solicito a claude que actualizara esta validación por que en la base de datos este campo no pueder ser null este campo es obligatorio lo cual en la validación debe ir required

## Solución BUG #03
En el modelo Taks.php se creo una función -> booted para permitir que cuando la tarea general pasara a terminada sus subtareas tambien fueran actualizadas
